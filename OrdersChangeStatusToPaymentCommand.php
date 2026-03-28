<?php

declare(strict_types=1);

namespace Orbita\Site\Command\Order;

use Orbita\Site\Domain\Enum\Order\OrderStatusEnum;
use Orbita\Site\Domain\Enum\OrderResponse\OrderResponseStatusEnum;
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
    name: 'orders:change-status:payment',
    description: 'change orders status to payment'
)]
class OrdersChangeStatusToPaymentCommand extends Command
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly OrderResponseService $orderResponseService,
        private readonly OrderResponseTripService $orderResponseTripService,
        private readonly PaymentService $paymentService,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $orders = $this->orderService->getAllByStatus(OrderStatusEnum::IN_PROGRESS);

            foreach ($orders as $order) {
                $orderId = (string) $order['id'];

                $orderResponseIds = $this->orderResponseService->getAllIdsByOrderIdAndStatus($orderId, OrderResponseStatusEnum::IN_PROGRESS);

                foreach ($orderResponseIds as $orderResponseId) {
                    if ($this->orderResponseTripService->isPaymentState($orderResponseId)) {
                        $this->paymentService->add($orderId, $orderResponseId);
                        $this->orderService->changeStatus($orderId, OrderStatusEnum::PAYMENT);
                        $this->orderResponseService->changeStatuses($orderResponseIds, OrderResponseStatusEnum::PAYMENT);
                    }
                }
            }

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $output->writeln('change order status to payment fail');
            $output->writeln($e->getMessage());
            return Command::FAILURE;
        }
    }
}
