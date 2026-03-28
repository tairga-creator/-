<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use stdClass;

class JsonHelper
{
    public static function encode(array $data): ?string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    }

    public static function decode(string $data): ?stdClass
    {
        return json_decode($data);
    }

    public static function decodeArray(string $data): ?array
    {
        return json_decode($data, true);
    }
}
