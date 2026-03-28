<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Edo;

use DateTime;
use Orbita\Site\Domain\Dto\DtoInterface;
use Orbita\Site\Domain\Enum\Edo\EdoDocumentSideStatusEnum;
use Orbita\Site\Domain\Enum\Edo\EdoDocumentStatusEnum;
use Orbita\Site\Domain\Enum\Edo\EdoDocumentTypeEnum;

class EdoDocumentDto implements DtoInterface
{
    private ?string $id = null;

    private ?string $side1Id = null;

    private ?string $side2Id = null;

    private ?string $orderId = null;

    private ?string $edoNumber = null;

    private ?string $documentNumber = null;

    private ?DateTime $documentDate = null;

    private ?EdoDocumentTypeEnum $type = null;

    private ?EdoDocumentStatusEnum $status = null;

    private ?EdoDocumentSideStatusEnum $side1Status = null;

    private ?EdoDocumentSideStatusEnum $side2Status = null;

    private ?DateTime $side1SignDate = null;

    private ?DateTime $side2SignDate = null;

    private ?DateTime $createdAt = null;

    private ?DateTime $updatedAt = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getSide1Id(): ?string
    {
        return $this->side1Id;
    }

    public function setSide1Id(?string $side1Id): void
    {
        $this->side1Id = $side1Id;
    }

    public function getSide2Id(): ?string
    {
        return $this->side2Id;
    }

    public function setSide2Id(?string $side2Id): void
    {
        $this->side2Id = $side2Id;
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function setOrderId(?string $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function getEdoNumber(): ?string
    {
        return $this->edoNumber;
    }

    public function setEdoNumber(?string $edoNumber): void
    {
        $this->edoNumber = $edoNumber;
    }

    public function getDocumentNumber(): ?string
    {
        return $this->documentNumber;
    }

    public function setDocumentNumber(?string $documentNumber): void
    {
        $this->documentNumber = $documentNumber;
    }

    public function getDocumentDate(): ?DateTime
    {
        return $this->documentDate;
    }

    public function setDocumentDate(?DateTime $documentDate): void
    {
        $this->documentDate = $documentDate;
    }

    public function getType(): ?EdoDocumentTypeEnum
    {
        return $this->type;
    }

    public function setType(?EdoDocumentTypeEnum $type): void
    {
        $this->type = $type;
    }

    public function getStatus(): ?EdoDocumentStatusEnum
    {
        return $this->status;
    }

    public function setStatus(?EdoDocumentStatusEnum $status): void
    {
        $this->status = $status;
    }

    public function getSide1Status(): ?EdoDocumentSideStatusEnum
    {
        return $this->side1Status;
    }

    public function setSide1Status(?EdoDocumentSideStatusEnum $side1Status): void
    {
        $this->side1Status = $side1Status;
    }

    public function getSide2Status(): ?EdoDocumentSideStatusEnum
    {
        return $this->side2Status;
    }

    public function setSide2Status(?EdoDocumentSideStatusEnum $side2Status): void
    {
        $this->side2Status = $side2Status;
    }

    public function getSide1SignDate(): ?DateTime
    {
        return $this->side1SignDate;
    }

    public function setSide1SignDate(?DateTime $side1SignDate): void
    {
        $this->side1SignDate = $side1SignDate;
    }

    public function getSide2SignDate(): ?DateTime
    {
        return $this->side2SignDate;
    }

    public function setSide2SignDate(?DateTime $side2SignDate): void
    {
        $this->side2SignDate = $side2SignDate;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTime $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}
