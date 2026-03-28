<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class RegExpHelper
{
    const PHONE = '/^(\+7)+([0-9]{10})$/';
    const CYRILLIC = '/^([а-яА-ЯЁё-]+)$/u';
    const TIME = '/^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/';
}
