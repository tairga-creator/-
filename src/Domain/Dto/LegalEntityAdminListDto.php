<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\LegalEntity;

use Orbita\Site\Domain\Dto\DtoInterface;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;

class LegalEntityAdminListDto implements DtoInterface
{
    private ?string $searchInn;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageCurrent;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageRecordsCount;

    public function getSearchInn(): ?string
    {
        return $this->searchInn;
    }

    public function setSearchInn(?string $searchInn): void
    {
        $this->searchInn = $searchInn;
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
