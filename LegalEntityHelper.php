<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use Orbita\Site\Domain\Enum\LegalEntity\LegalEntityTypeEnum;

class LegalEntityHelper
{
    public const ORBITA_COMPANY_NAME = 'ООО «СТУДИЯ 89»';
    public const ORBITA_DIRECTOR = 'Габараев Алан Сергеевич';
    public const ORBITA_INN = '7713488175';
    public const ORBITA_KPP = '771301001';
    public const ORBITA_OGRN = '1227700178298';
    public const ORBITA_YUR_ADDRESS = 'г. Москва, Дмитровское шоссе, д. 89, кв./оф. 26';
    public const ORBITA_BANK_ACCOUNT = '40702810502360003910';
    public const ORBITA_BANK_NAME = 'АО «АЛЬФА-БАНК»';
    public const ORBITA_BANK_BIK = '044525593';
    public const ORBITA_BANK_COR_ACCAUNT = '30101810200000000593';
    public const ORBITA_PHONE = '+79151801115';
    public const ORBITA_EMAIL = 'office@orbitapro.ru';
    public const ORBITA_ESCROW_ACCOUNT_NUMBER = 'xxxx';
    public const ORBITA_ESCROW_ACCOUNT_DATE = '00.00.0000';

    public static function getCompanyName(string $legalEntityType, string $legalEntityName): string
    {
        return sprintf('%s «%s»', LegalEntityTypeEnum::getStringRuValueFromString($legalEntityType), $legalEntityName);
    }
}
