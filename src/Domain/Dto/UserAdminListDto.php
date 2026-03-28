<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\User;

use Orbita\Site\Application\Helper\ConstraintMessageHelper;
use Orbita\Site\Application\Helper\RegExpHelper;
use Orbita\Site\Domain\Dto\DtoInterface;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class UserAdminListDto implements DtoInterface
{
    #[Regex(
        pattern: RegExpHelper::PHONE,
        message: ConstraintMessageHelper::REGEX_PHONE
    )]
    private ?string $searchPhone;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageCurrent;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageRecordsCount;

    public function getSearchPhone(): ?string
    {
        return $this->searchPhone;
    }

    public function setSearchPhone(?string $searchPhone): void
    {
        $this->searchPhone = $searchPhone;
    }

    public function getPageCurrent(): ?string
    {
        return $this->pageCurrent;
    }

    public function setPageCurrent(?string $pageCurrent): void
    {
        $this->pageCurrent = $pageCurrent;
    }

    public function getPageRecordsCount(): ?string
    {
        return $this->pageRecordsCount;
    }

    public function setPageRecordsCount(?string $pageRecordsCount): void
    {
        $this->pageRecordsCount = $pageRecordsCount;
    }
}
