<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class MathHelper
{
    const SCALE = 20;

    public static function bcadd(float|string $param1, float|string $param2, $isReturnFloat = false): string|float
    {
        $param1 = is_float($param1) ? (string) $param1 : $param1;
        $param2 = is_float($param2) ? (string) $param2 : $param2;

        $result = (float) bcadd($param1, $param2, self::SCALE);

        return $isReturnFloat ? $result : (string) $result;
    }

    public static function bcsub(float|string $param1, float|string $param2, $isReturnFloat = false): string|float
    {
        $param1 = is_float($param1) ? (string) $param1 : $param1;
        $param2 = is_float($param2) ? (string) $param2 : $param2;

        $result = (float) bcsub($param1, $param2, self::SCALE);

        return $isReturnFloat ? $result : (string) $result;
    }

    public static function bccomp(float|string $param1, float|string $param2): int
    {
        $param1 = is_float($param1) ? (string) $param1 : $param1;
        $param2 = is_float($param2) ? (string) $param2 : $param2;

        return bccomp($param1, $param2, self::SCALE);
    }

    public static function bcmul(float|string $param1, float|string $param2, $isReturnFloat = false): string|float
    {
        $param1 = is_float($param1) ? (string) $param1 : $param1;
        $param2 = is_float($param2) ? (string) $param2 : $param2;

        $result = (float) bcmul($param1, $param2, self::SCALE);

        return $isReturnFloat ? $result : (string) $result;
    }
}
