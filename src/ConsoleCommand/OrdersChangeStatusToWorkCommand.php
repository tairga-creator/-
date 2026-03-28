<?php

declare(strict_types=1);

namespace Orbita\Site\Command\Order;

use Orbita\Site\Domain\Enum\Order\OrderStatusEnum;
use Orbita\Site\Domain\Enum\OrderResponse\OrderResponseStatusEnum;
use Orbita\Site\Domain\Service\OrderResponseService;
use Orbita\Site\Domain\Service\OrderService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

#[AsCommand(
    name: 'orders:change-status:work',
    description: 'change orders status to work'
)]
class OrdersChangeStatusToWorkCommand extends Command
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly OrderResponseService $orderResponseService,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $orders = $this->orderService->getAllByStatus(OrderStatusEnum::WITH_RESPONSES);

            foreach ($orders as $order) {
                $orderId = (string) $order['id'];

                $orderCargoInfoEstimatedVolume = (string) $order['data']['cargo_info']['estimated_volume'];
                $orderResponsesAcceptedEstimatedVolume = (string) $this->orderResponseService->getResponsesAcceptedTotal($orderId);

                if ($orderCargoInfoEstimatedVolume == $orderResponsesAcceptedEstimatedVolume) {
                    $this->orderService->changeStatus($orderId, OrderStatusEnum::IN_PROGRESS);

                    $orderResponsesIds = $this->orderResponseService->getAllIdsByOrderIdAndStatus($orderId, OrderResponseStatusEnum::ACCEPTED);
                    $this->orderResponseService->changeStatuses($orderResponsesIds, OrderResponseStatusEnum::IN_PROGRESS);
                }
            }

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $output->writeln('change orders status to work fail');
            $output->writeln($e->getMessage());
            return Command::FAILURE;
        }
    }
}
