<?php

declare(strict_types=1);

namespace Orbita\Site\Application\Helper;

use Orbita\Site\Domain\Enum\OrderResponse\OrderResponseTypeEnum;
use Orbita\Site\Domain\Json\OrderResponse\OrderResponseAgreeDataJson;
use Orbita\Site\Domain\Json\OrderResponse\OrderResponseCounterofferDataJson;
use Orbita\Site\Infrastructure\Database\Entity\OrderResponseEntity;

class OrderHelper
{
    private const ORDER_NUMBER_MASK = 'RU';

    public static function getOrderRuInnNumber(string $inn, string $number): string
    {
        return
            sprintf(
                '%s-%s-%s',
                self::ORDER_NUMBER_MASK,
                substr($inn, -5),
                $number
            );
    }

    public static function convertOrderResponseDataByType(array|OrderResponseEntity $item): array
    {
        $type = is_array($item) ? $item['type'] : $item->getType();
        $data = is_array($item) ? $item['data'] : $item->getData();

        return
            $type == OrderResponseTypeEnum::AGREE->value
                ? (new OrderResponseAgreeDataJson)->convert($data)
                : (new OrderResponseCounterofferDataJson)->convert($data)
            ;
    }

}
