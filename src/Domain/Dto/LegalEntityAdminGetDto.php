<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\LegalEntity;

use Orbita\Site\Domain\Dto\DtoInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Uuid;

class LegalEntityAdminGetDto implements DtoInterface
{
    #[NotBlank]
    #[Uuid]
    private ?string $id;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }
}
