<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use Orbita\Site\Domain\Enum\LegalEntity\LegalEntityTypeEnum;

class UserHelper
{
    public static function getUserFullName(
        string $lastName,
        string $firstName,
        string $middleName
    ): string
    {
        return sprintf('%s %s %s', $lastName, $firstName, $middleName);
    }
}
