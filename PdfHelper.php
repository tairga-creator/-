<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use Orbita\Site\Domain\Enum\LegalEntity\LegalEntityTypeEnum;
use Orbita\Site\Domain\Enum\Order\OrderPaymentMethodEnum;
use Orbita\Site\Domain\Enum\OrderResponse\OrderResponseTypeEnum;
use Orbita\Site\Domain\Enum\Vehicle\VehicleLoadMethodEnum;
use Orbita\Site\Domain\Enum\Vehicle\VehicleTypeEnum;
use Orbita\Site\Infrastructure\Database\Entity\ConsigneeEntity;
use Orbita\Site\Infrastructure\Database\Entity\LegalEntityEntity;
use Orbita\Site\Infrastructure\Database\Entity\OrderEntity;
use Orbita\Site\Infrastructure\Database\Entity\OrderResponseEntity;
use Orbita\Site\Infrastructure\Database\Entity\PlaceEntity;
use Orbita\Site\Infrastructure\Database\Entity\ShipperEntity;
use Symfony\Component\Security\Core\User\UserInterface;

class PdfHelper
{
    public const DIRECTOR_BASIS_USTAV_WHAT = 'Устава';

    public static function addOrbitaCompanyInfo(array $params): array
    {
        $params['orbita_company_name'] = LegalEntityHelper::ORBITA_COMPANY_NAME;
        $params['orbita_director'] = LegalEntityHelper::ORBITA_DIRECTOR;
        $params['orbita_escrow_account_number'] = LegalEntityHelper::ORBITA_ESCROW_ACCOUNT_NUMBER;
        $params['orbita_escrow_account_date'] = LegalEntityHelper::ORBITA_ESCROW_ACCOUNT_DATE;
        $params['orbita_company_inn'] = LegalEntityHelper::ORBITA_INN;
        $params['orbita_company_kpp'] = LegalEntityHelper::ORBITA_KPP;
        $params['orbita_company_ogrn'] = LegalEntityHelper::ORBITA_OGRN;
        $params['orbita_company_yur_address'] = LegalEntityHelper::ORBITA_YUR_ADDRESS;
        $params['orbita_bank_account'] = LegalEntityHelper::ORBITA_BANK_ACCOUNT;
        $params['orbita_company_bank_name'] = LegalEntityHelper::ORBITA_BANK_NAME;
        $params['orbita_company_bank_bik'] = LegalEntityHelper::ORBITA_BANK_BIK;
        $params['orbita_company_bank_cor_accaunt'] = LegalEntityHelper::ORBITA_BANK_COR_ACCAUNT;
        $params['orbita_company_phone'] = LegalEntityHelper::ORBITA_PHONE;
        $params['orbita_company_email'] = LegalEntityHelper::ORBITA_EMAIL;

        $params['orbita_director_basis'] = self::DIRECTOR_BASIS_USTAV_WHAT;

        return $params;
    }

    public static function getServiceAgreementLegalEntityDataByType(
        array $params,
        LegalEntityEntity $legalEntity,
        UserInterface $user
    ): array
    {
        $bankAccountData = $legalEntity->getBankAccount();

        if ($legalEntity->getType() == LegalEntityTypeEnum::IP->value) {
            $params['is_company_type_ip'] = true;
            $params['ip_fio'] = $legalEntity->getDirector();
            $params['ip_egrip_number'] = $legalEntity->getOgrn();
            $params['ip_inn'] = $legalEntity->getInn();
            $params['ip_reg_address'] = $legalEntity->getAddress();
            $params['ip_bank_account'] = $bankAccountData['account'];
            $params['ip_bank_name'] = $bankAccountData['name'];
            $params['ip_bank_bik'] = $bankAccountData['bik'];
            $params['ip_bank_cor_account'] = $bankAccountData['correspondent_account'];
            $params['ip_phone'] = $user->getPhone();
            $params['ip_email'] = $user->getEmail();
        } else {
            $params['company_name'] = LegalEntityHelper::getCompanyName($legalEntity->getType(), $legalEntity->getName());
            $params['company_director'] = $legalEntity->getDirector();
            $params['company_director_basis'] = self::DIRECTOR_BASIS_USTAV_WHAT;
            $params['company_inn'] = $legalEntity->getInn();
            $params['company_kpp'] = $legalEntity->getKpp();
            $params['company_ogrn'] = $legalEntity->getOgrn();
            $params['company_yur_address'] = $legalEntity->getAddress();
            $params['company_bank_account'] = $bankAccountData['account'];
            $params['company_bank_name'] = $bankAccountData['name'];
            $params['company_bank_bik'] = $bankAccountData['bik'];
            $params['company_bank_cor_accaunt'] = $bankAccountData['correspondent_account'];
            $params['company_phone'] = $user->getPhone();
            $params['company_email'] = $user->getEmail();
        }

        return $params;
    }

    public static function getContractorsLegalEntityDataByType(
        array $params,
        LegalEntityEntity $legalEntity1,
        LegalEntityEntity $legalEntity2,
        UserInterface $user1,
        UserInterface $user2
    ): array
    {
        $legalEntity1BankAccountData = $legalEntity1->getBankAccount();
        $legalEntity2BankAccountData = $legalEntity2->getBankAccount();

        if ($legalEntity1->getType() == LegalEntityTypeEnum::IP->value) {
            $params['is_company1_type_ip'] = true;
            $params['ip1_fio'] = $legalEntity1->getDirector();
            $params['ip1_egrip_number'] = $legalEntity1->getOgrn();
            $params['ip1_inn'] = $legalEntity1->getInn();
            $params['ip1_reg_address'] = $legalEntity1->getAddress();
            $params['ip1_bank_account'] = $legalEntity1BankAccountData['account'];
            $params['ip1_bank_name'] = $legalEntity1BankAccountData['name'];
            $params['ip1_bank_bik'] = $legalEntity1BankAccountData['bik'];
            $params['ip1_bank_cor_accaunt'] = $legalEntity1BankAccountData['correspondent_account'];
            $params['ip1_phone'] = $user1->getPhone();
            $params['ip1_email'] = $user1->getEmail();
        } else {
            $params['company1_name'] = LegalEntityHelper::getCompanyName($legalEntity1->getType(), $legalEntity1->getName());
            $params['company1_director'] = $legalEntity1->getDirector();
            $params['company1_director_basis'] = self::DIRECTOR_BASIS_USTAV_WHAT;
            $params['company1_inn'] = $legalEntity1->getInn();
            $params['company1_kpp'] = $legalEntity1->getKpp();
            $params['company1_ogrn'] = $legalEntity1->getOgrn();
            $params['company1_yur_address'] = $legalEntity1->getAddress();
            $params['company1_bank_account'] = $legalEntity1BankAccountData['account'];
            $params['company1_bank_name'] = $legalEntity1BankAccountData['name'];
            $params['company1_bank_bik'] = $legalEntity1BankAccountData['bik'];
            $params['company1_bank_cor_accaunt'] = $legalEntity1BankAccountData['correspondent_account'];
            $params['company1_phone'] = $user1->getPhone();
            $params['company1_email'] = $user1->getEmail();
        }

        if ($legalEntity2->getType() == LegalEntityTypeEnum::IP->value) {
            $params['is_company2_type_ip'] = true;
            $params['ip2_fio'] = $legalEntity2->getDirector();
            $params['ip2_egrip_number'] = $legalEntity2->getOgrn();
            $params['ip2_inn'] = $legalEntity2->getInn();
            $params['ip2_reg_address'] = $legalEntity2->getAddress();
            $params['ip2_bank_account'] = $legalEntity2BankAccountData['account'];
            $params['ip2_bank_name'] = $legalEntity2BankAccountData['name'];
            $params['ip2_bank_bik'] = $legalEntity2BankAccountData['bik'];
            $params['ip2_bank_cor_accaunt'] = $legalEntity2BankAccountData['correspondent_account'];
            $params['ip2_phone'] = $user2->getPhone();
            $params['ip2_email'] = $user2->getEmail();
        } else {
            $params['company2_name'] = LegalEntityHelper::getCompanyName($legalEntity2->getType(), $legalEntity2->getName());
            $params['company2_director'] = $legalEntity2->getDirector();
            $params['company2_director_basis'] = self::DIRECTOR_BASIS_USTAV_WHAT;
            $params['company2_inn'] = $legalEntity2->getInn();
            $params['company2_kpp'] = $legalEntity2->getKpp();
            $params['company2_ogrn'] = $legalEntity2->getOgrn();
            $params['company2_yur_address'] = $legalEntity2->getAddress();
            $params['company2_bank_account'] = $legalEntity2BankAccountData['account'];
            $params['company2_bank_name'] = $legalEntity2BankAccountData['name'];
            $params['company2_bank_bik'] = $legalEntity2BankAccountData['bik'];
            $params['company2_bank_cor_accaunt'] = $legalEntity2BankAccountData['correspondent_account'];
            $params['company2_phone'] = $user2->getPhone();
            $params['company2_email'] = $user2->getEmail();
        }

        return $params;
    }

    public static function getContractorsCargoInfo(
        array $params,
        OrderEntity $order,
        OrderResponseEntity $orderResponse,
        ShipperEntity $shipper,
        PlaceEntity $shipperPlace,
        ConsigneeEntity $consignee,
        PlaceEntity $consigneePlace,
    ): array
    {
        $orderData = $order->getData();
        $orderResponseData = $orderResponse->getData();

        $params['cargo_info1'] = sprintf('%s %s',
            $shipper->getInn(),
            LegalEntityHelper::getCompanyName($shipper->getType(), $shipper->getName())
        );

        $params['cargo_info2'] = $shipperPlace->getAddressFact();

        $params['cargo_info3'] = sprintf('%s %s',
            $shipper->getPhone(),
            $shipper->getPhoneAdd()
        );

        $params['cargo_info4'] = sprintf('%s %s',
            $consignee->getInn(),
            LegalEntityHelper::getCompanyName($consignee->getType(), $consignee->getName())
        );

        $params['cargo_info5'] = $consigneePlace->getAddressFact();

        $params['cargo_info6'] = sprintf('%s %s',
            $consignee->getPhone(),
            $consignee->getPhoneAdd()
        );

        $params['cargo_info7'] = $orderData['cargo_info']['name'];
        $params['cargo_info8'] = $orderData['cargo_info']['cost_cargo'];
        $params['cargo_info9'] = $orderData['cargo_info']['permissible_losses_volume'];

        $params['cargo_info10'] = $orderResponseData['cargo_info']['estimated_volume'];

        if ($orderResponse->getType() == OrderResponseTypeEnum::COUNTEROFFER->value) {
            $cargoInfo11 = $orderResponseData['cargo_info']['daily_export_volume'];
            $cargoInfo12 = $orderResponseData['financial_conditions']['prepaid_loaded_weight'];
            $cargoInfo13 = $orderResponseData['cargo_info']['cost_per_ton'];
            $cargoInfo16 = $orderResponseData['transportation_conditions']['removal_from'];
        } else {
            $cargoInfo11 = $orderData['cargo_info']['daily_export_volume'];
            $cargoInfo12 = $orderData['financial_conditions']['prepaid_loaded_weight'];
            $cargoInfo13 = $orderData['cargo_info']['cost_per_ton'];
            $cargoInfo16 = $orderData['transportation_conditions']['removal_from'];
        }

        $params['cargo_info11'] = $cargoInfo11;
        $params['cargo_info12'] = $cargoInfo12;
        $params['cargo_info13'] = $cargoInfo13;

        $cargoInfoPaymentMethod = $orderData['financial_conditions']['payment_method'];
        $params['cargo_info14'] = OrderPaymentMethodEnum::getStringRuValueFromString($cargoInfoPaymentMethod);

        $params['cargo_info15'] = $orderData['financial_conditions']['payment_deferment'];

        $params['cargo_info16'] = $cargoInfo16;

        $params['cargo_info17'] = $orderData['transportation_conditions']['removal_to'];

        $transportationConditionsVehicleType = $orderData['transportation_conditions']['vehicle_type'];
        $params['cargo_info18'] = VehicleTypeEnum::getStringRuValueFromString($transportationConditionsVehicleType);

        $transportationConditionsLoadMethod = $orderData['transportation_conditions']['load_method'];
        $params['cargo_info19'] = VehicleLoadMethodEnum::getStringRuValueFromString($transportationConditionsLoadMethod);

        $params['cargo_info20'] = $orderData['transportation_conditions']['scales_capacity'];

        return $params;
    }
}
