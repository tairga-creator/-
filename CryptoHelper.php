<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class CryptoHelper
{
    private const ALGO_AES_256_CTR = 'aes-256-ctr';

    public static function decrypt(string $data): ?array
    {
        $jsonData = openssl_decrypt($data, self::ALGO_AES_256_CTR, self::getKey());
        return json_decode($jsonData, true);
    }

    public static function encrypt(array $data): ?string
    {
        $jsonData = json_encode($data);
        return openssl_encrypt($jsonData, self::ALGO_AES_256_CTR, self::getKey());
    }

    private static function getKey()
    {
        return $_ENV['CRYPTO_KEY'];
    }
}
