<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Consignee;

use DateTime;
use Orbita\Site\Domain\Dto\DtoInterface;
use Orbita\Site\Domain\Enum\Consignee\ConsigneeTypeEnum;

class ConsigneeDto implements DtoInterface
{
    private ?string $id = null;

    private ?string $inn = null;

    private ?string $ogrn = null;

    private ?string $kpp = null;

    private ?ConsigneeTypeEnum $type = null;

    private ?string $name = null;

    private ?string $phone = null;

    private ?string $phoneAdd = null;

    private ?string $email = null;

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

    public function getInn(): ?string
    {
        return $this->inn;
    }

    public function setInn(?string $inn): void
    {
        $this->inn = $inn;
    }

    public function getOgrn(): ?string
    {
        return $this->ogrn;
    }

    public function setOgrn(?string $ogrn): void
    {
        $this->ogrn = $ogrn;
    }

    public function getKpp(): ?string
    {
        return $this->kpp;
    }

    public function setKpp(?string $kpp): void
    {
        $this->kpp = $kpp;
    }

    public function getType(): ?ConsigneeTypeEnum
    {
        return $this->type;
    }

    public function setType(?ConsigneeTypeEnum $type): void
    {
        $this->type = $type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getPhoneAdd(): ?string
    {
        return $this->phoneAdd;
    }

    public function setPhoneAdd(?string $phoneAdd): void
    {
        $this->phoneAdd = $phoneAdd;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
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
