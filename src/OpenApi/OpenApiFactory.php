<?php

namespace App\OpenApi;

use ApiPlatform\OpenApi\Factory\OpenApiFactoryInterface;
use ApiPlatform\OpenApi\Model;
use ApiPlatform\OpenApi\OpenApi;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(decorates: 'api_platform.openapi.factory')]
final readonly class OpenApiFactory implements OpenApiFactoryInterface
{
    public function __construct(
        private OpenApiFactoryInterface $decorated,
    ) {
    }

    public function __invoke(array $context = []): OpenApi
    {
        $openApi = ($this->decorated)($context);

        $components = $openApi->getComponents();

        $components = $components->withSecuritySchemes(
            new \ArrayObject([
                'JWT' => new Model\SecurityScheme(
                    type: 'http',
                    scheme: 'bearer',
                    bearerFormat: 'JWT',
                ),
            ])
        );

        $openApi = $openApi->withComponents($components);

        $openApi->getPaths()->addPath(
            '/auth/refresh',
            new Model\PathItem(
                post: new Model\Operation(
                    operationId: 'auth_refresh',
                    tags: ['Authentication'],
                    responses: [
                        '200' => new Model\Response(
                            description: 'New JWT token'
                        ),
                        '401' => new Model\Response(
                            description: 'Invalid or expired refresh token'
                        ),
                    ],
                    summary: 'Refresh JWT token',
                    description: 'Refresh the JWT access token using the refresh token stored in the cookie.',
                )
            )
        );

        return $openApi;
    }
}
