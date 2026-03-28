<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class PhoneHelper
{
    public static function convertFromQuery(string $phone): ?string
    {
        return str_replace(' ', '+', $phone);
    }
}
