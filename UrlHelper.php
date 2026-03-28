<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

class UrlHelper
{
    private const BASE_LOGIN = '/login';
    private const EMPLOYEE_INVITE_GET = '/employee/invate/get?id=';

    public static function baseLogin(): string
    {
        return self::getFrontendHost().self::BASE_LOGIN;
    }

    public static function employeeInviteGet(string $id): string
    {
        return self::getFrontendHost().self::EMPLOYEE_INVITE_GET.$id;
    }

    private static function getFrontendHost()
    {
        return $_ENV['APP_FRONTEND_HOST'];
    }
}
