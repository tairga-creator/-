<?php

declare(strict_types=1);

namespace Orbita\Site\Command\Order;

use Orbita\Site\Domain\Enum\Order\OrderStatusEnum;
use Orbita\Site\Domain\Enum\OrderResponse\OrderResponseStatusEnum;
use Orbita\Site\Domain\Enum\OrderResponseTrip\OrderResponseTripStatusEnum;
use Orbita\Site\Domain\Service\OrderResponseService;
use Orbita\Site\Domain\Service\OrderResponseTripService;
use Orbita\Site\Domain\Service\OrderService;
use Orbita\Site\Domain\Service\PaymentService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

#[AsCommand(
    name: 'orders:change-status:archive',
    description: 'change orders status to archive'
)]
class OrdersChangeStatusToArchiveCommand extends Command
{
    public function __construct(
        private readonly OrderService             $orderService,
        private readonly OrderResponseService     $orderResponseService,
        private readonly OrderResponseTripService $orderResponseTripService,
        private readonly PaymentService           $paymentService
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $orders = $this->orderService->getAllByStatus(OrderStatusEnum::PAYMENT);

            foreach ($orders as $order) {
                $orderId = (string) $order['id'];

                $orderResponseIds = $this->orderResponseService->getAllIdsByOrderIdAndStatus($orderId, OrderResponseStatusEnum::PAYMENT);

                foreach ($orderResponseIds as $orderResponseId) {
                    if ($this->paymentService->isPaymentSuccessByOrderResponseId($orderResponseId)) {
                        $orderResponseTripIds = $this->orderResponseTripService->getAllIdsByOrderResponseIdAndStatus($orderResponseId, OrderResponseTripStatusEnum::COMPLETED);

                        foreach ($orderResponseTripIds as $orderResponseTripId) {
                            $this->orderResponseTripService->changeStatus($orderResponseTripId, OrderResponseTripStatusEnum::ARCHIVE);
                        }

                        $this->orderService->changeStatus($orderId, OrderStatusEnum::ARCHIVE);
                        $this->orderResponseService->changeStatuses($orderResponseIds, OrderResponseStatusEnum::ARCHIVE);
                    }
                }
            }

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $output->writeln('change order status to archive fail');
            $output->writeln($e->getMessage());
            return Command::FAILURE;
        }
    }
}
