<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\Vehicle;

use Orbita\Site\Application\Helper\ConstraintMessageHelper;
use Orbita\Site\Domain\Dto\DtoInterface;
use Orbita\Site\Domain\Enum\Vehicle\VehicleModerationStatusEnum;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Constraints\Uuid;

class VehicleAdminModerationDto implements DtoInterface
{
    #[NotBlank]
    #[Uuid]
    private ?string $id;

    #[NotBlank]
    #[Type(
        type: VehicleModerationStatusEnum::class,
        message: ConstraintMessageHelper::TYPE_SHOULD_BE_OF.'VehicleModerationStatusEnum.'
    )]
    private string|VehicleModerationStatusEnum|null $status;

    #[NotBlank]
    private ?string $message;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStatus(): string|VehicleModerationStatusEnum|null
    {
        return $this->status;
    }

    public function setStatus(string|VehicleModerationStatusEnum|null $status): void
    {
        if (is_string($status)) {
            $status = VehicleModerationStatusEnum::tryFrom($status) ?? $status;
        }

        $this->status = $status;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }
}
