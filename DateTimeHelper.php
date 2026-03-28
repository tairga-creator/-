<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use DateTime;

class DateTimeHelper
{
    const DEFAULT_DATE_FORMAT = 'd.m.Y';
    const DEFAULT_DATE_TIME_FORMAT = 'd.m.Y H:i:s';

    const DB_TIMESTAMP_FORMAT = 'c';

    const LOGS_DATE_FORMAT = 'd-m-o';
    const LOGS_TIME_FORMAT = 'H:i:s';

    public static function isValidDate(string $date, $format = self::DEFAULT_DATE_FORMAT): bool
    {
        $dateTime = DateTime::createFromFormat($format, $date);
        return $dateTime && $dateTime->format($format) === $date;
    }

    public static function dbNowTimestamp(): ?string
    {
        return (new DateTime())->format(self::DB_TIMESTAMP_FORMAT);
    }

    public static function dbNowTimestampOffsetDays(string $offset): ?string
    {
        return (new DateTime())->modify($offset.' day')->format(self::DB_TIMESTAMP_FORMAT);
    }

    public static function logsNowDate(): ?string
    {
        return (new DateTime())->format(self::LOGS_DATE_FORMAT);
    }

    public static function logsNowTime(): ?string
    {
        return (new DateTime())->format(self::LOGS_TIME_FORMAT);
    }

    public static function defaultNowDate(): ?string
    {
        return (new DateTime())->format(self::DEFAULT_DATE_FORMAT);
    }

    public static function formatDateFromDateTime(?DateTime $dateTime): ?string
    {
        if (is_null($dateTime)) {
            return null;
        }

        return $dateTime->format(self::DEFAULT_DATE_FORMAT);
    }

    public static function formatDateTimeFromDateTime(?DateTime $dateTime): ?string
    {
        if (is_null($dateTime)) {
            return null;
        }

        return $dateTime->format(self::DEFAULT_DATE_TIME_FORMAT);
    }

    public static function formatDateFromString(?string $date): ?DateTime
    {
        if (is_null($date)) {
            return null;
        }

        return new DateTime($date);
    }
}

