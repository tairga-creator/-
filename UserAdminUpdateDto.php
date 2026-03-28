<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\User;

use Orbita\Site\Application\Helper\ConstraintMessageHelper;
use Orbita\Site\Application\Helper\RegExpHelper;
use Orbita\Site\Domain\Dto\DtoInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Uuid;

class UserAdminUpdateDto implements DtoInterface
{
    #[NotBlank]
    #[Uuid]
    private ?string $id;

    #[Regex(
        pattern: RegExpHelper::PHONE,
        message: ConstraintMessageHelper::REGEX_PHONE
    )]
    private ?string $phone;

    #[Length(
        min: 6,
        max: 30
    )]
    private ?string $password;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
}
