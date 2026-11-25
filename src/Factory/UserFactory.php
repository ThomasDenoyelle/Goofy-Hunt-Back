<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<User>
 */
final class UserFactory extends PersistentObjectFactory
{
    /**
     * @var array<string, string>
     */
    private static array $hashedPasswords;

    public function __construct(private readonly ?UserPasswordHasherInterface $passwordHasher = null)
    {
        parent::__construct();
    }

    #[\Override]
    public static function class(): string
    {
        return User::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        $firstname = self::faker()->firstName();
        $lastname = self::faker()->lastName();

        return [
            'email' => sprintf(
                '%s.%s.%d@example.com',
                self::emailPart($firstname),
                self::emailPart($lastname),
                self::faker()->unique()->numberBetween(1, 99999)
            ),
            'firstname' => $firstname,
            'lastname' => $lastname,
            'password' => 'test',
            'roles' => ['ROLE_USER'],
            'isVerified' => true,
        ];
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user): void {
                if (null === $this->passwordHasher) {
                    return;
                }

                $plainPassword = $user->getPassword();
                $user->setPassword(
                    self::$hashedPasswords[$plainPassword] ??= $this->passwordHasher->hashPassword($user, $plainPassword)
                );
            })
        ;
    }

    private static function emailPart(string $name): string
    {
        $ascii = strtolower((string) iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name));

        return trim((string) preg_replace('/[^a-z0-9]+/', '-', $ascii), '-');
    }
}
