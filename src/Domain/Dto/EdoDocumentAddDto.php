<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Edo;

use Orbita\Site\Application\Helper\ConstraintMessageHelper;
use Orbita\Site\Application\Helper\DateTimeHelper;
use Orbita\Site\Domain\Dto\DtoInterface;
use Orbita\Site\Domain\Enum\Edo\EdoDocumentTypeEnum;
use Orbita\Site\Domain\Enum\Storage\StorageFileUploadMessageEnum;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Constraints\Uuid;

class EdoDocumentAddDto implements DtoInterface
{
    #[NotBlank]
    #[Choice(
        ['1','2'],
        message: ConstraintMessageHelper::CHOICE_VALUES.'1, 2.'
    )]
    private ?string $sideNumber;

    #[NotBlank]
    #[Uuid]
    private ?string $sideId;

    #[Uuid]
    private ?string $orderId;

    #[DateTime(
        format: DateTimeHelper::DEFAULT_INPUT_DATE_FORMAT,
        message: ConstraintMessageHelper::DATE_TIME_DEFAULT_INPUT_DATE
    )]
    private ?string $sideSignDate;

    #[NotBlank]
    #[Type(
        type: EdoDocumentTypeEnum::class,
        message: ConstraintMessageHelper::TYPE_SHOULD_BE_OF.'EdoDocumentTypeEnum.'
    )]
    private string|EdoDocumentTypeEnum|null $type;

    private ?string $documentNumber;

    #[DateTime(
        format: DateTimeHelper::DEFAULT_INPUT_DATE_FORMAT,
        message: ConstraintMessageHelper::DATE_TIME_DEFAULT_INPUT_DATE
    )]
    private ?string $documentDate;

    #[NotBlank]
    #[File(
        maxSize: '10m',
        mimeTypes: ['application/pdf','image/png','image/jpeg'],
        maxSizeMessage: StorageFileUploadMessageEnum::MAX_SIZE->value,
        mimeTypesMessage: StorageFileUploadMessageEnum::MIME_TYPES->value,
        extensions: ['pdf','png','jpg','jpeg'],
        extensionsMessage: StorageFileUploadMessageEnum::EXTENSIONS->value
    )]
    private ?UploadedFile $document;

    public function getSideNumber(): ?string
    {
        return $this->sideNumber;
    }

    public function setSideNumber(?string $sideNumber): void
    {
        $this->sideNumber = $sideNumber;
    }

    public function getSideId(): ?string
    {
        return $this->sideId;
    }

    public function setSideId(?string $sideId): void
    {
        $this->sideId = $sideId;
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function setOrderId(?string $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function getSideSignDate(): ?string
    {
        return $this->sideSignDate;
    }

    public function setSideSignDate(?string $sideSignDate): void
    {
        $this->sideSignDate = $sideSignDate;
    }

    public function getType(): string|EdoDocumentTypeEnum|null
    {
        return $this->type;
    }

    public function setType(string|EdoDocumentTypeEnum|null $type): void
    {
        if (is_string($type)) {
            $type = EdoDocumentTypeEnum::tryFrom($type) ?? $type;
        }

        $this->type = $type;
    }

    public function getDocumentNumber(): ?string
    {
        return $this->documentNumber;
    }

    public function setDocumentNumber(?string $documentNumber): void
    {
        $this->documentNumber = $documentNumber;
    }

    public function getDocumentDate(): ?string
    {
        return $this->documentDate;
    }

    public function setDocumentDate(?string $documentDate): void
    {
        $this->documentDate = $documentDate;
    }

    public function getDocument(): ?UploadedFile
    {
        return $this->document;
    }

    public function setDocument(?UploadedFile $document): void
    {
        $this->document = $document;
    }

    public function getDocumentOriginalName(): string
    {
        return $this->document->getClientOriginalName();
    }
}
