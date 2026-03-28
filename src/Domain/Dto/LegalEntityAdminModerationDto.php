<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\LegalEntity;

use Orbita\Site\Application\Helper\ConstraintMessageHelper;
use Orbita\Site\Domain\Dto\DtoInterface;
use Orbita\Site\Domain\Enum\LegalEntity\LegalEntityModerationStatusEnum;
use Symfony\Component\Validator\Constraints\Expression;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Constraints\Uuid;

class LegalEntityAdminModerationDto implements DtoInterface
{
    #[NotBlank]
    #[Uuid]
    private ?string $id;

    #[NotBlank]
    #[Type(
        type: LegalEntityModerationStatusEnum::class,
        message: ConstraintMessageHelper::TYPE_SHOULD_BE_OF.'LegalEntityModerationStatusEnum.'
    )]
    private string|LegalEntityModerationStatusEnum|null $status;

    #[Expression(
        expression: 'this.reasonConstraint()',
        message: ConstraintMessageHelper::EXPRESSION_NOT_BE_BLANK
    )]
    private ?string $reason;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getStatus(): string|LegalEntityModerationStatusEnum|null
    {
        return $this->status;
    }

    public function setStatus(string|LegalEntityModerationStatusEnum|null $status): void
    {
        if (is_string($status)) {
            $status = LegalEntityModerationStatusEnum::tryFrom($status) ?? $status;
        }

        $this->status = $status;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): void
    {
        $this->reason = $reason;
    }

    public function reasonConstraint(): bool
    {
        if ($this->getStatus() == LegalEntityModerationStatusEnum::DECLINE) {
            if (is_null($this->getReason())) {
                return false;
            }
        }

        return true;
    }
}
