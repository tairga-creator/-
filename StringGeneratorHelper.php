<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class StringGeneratorHelper
{
    public const KEYSPACE_NUMBERS = '0123456789';
    public const KEYSPACE_CHARS_DOWN = 'abcdefghijklmnopqrstuvwxyz';
    public const KEYSPACE_CHARS_UP = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    public const KEYSPACE_SPECIAL = '[]{}()#@!%<>&';

    public static function userPassword(): ?string
    {
        return self::randomString(6, self::KEYSPACE_NUMBERS.self::KEYSPACE_CHARS_DOWN.self::KEYSPACE_CHARS_UP);
    }

    public static function storageDocTypeId(): ?string
    {
        return self::randomString(8, self::KEYSPACE_NUMBERS.self::KEYSPACE_CHARS_DOWN);
    }

    private static function randomString(int $length, string $keyspace): string
    {
        $pieces = [];
        $max = mb_strlen($keyspace) - 1;

        for ($i = 0; $i < $length; ++$i) {
            $pieces[] = $keyspace[random_int(0, $max)];
        }

        return implode('', $pieces);
    }

    public static function smsConfirmationCode(): string
    {
        return (string) random_int(1000, 9999);
    }
}
