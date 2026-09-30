<?php

declare(strict_types=1);

namespace App\Dto;

final class UserAvatar
{
    public function __construct(
        public readonly ?string $avatar,
    ) {
    }
}
