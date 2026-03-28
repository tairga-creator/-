<?php

declare(strict_types=1);

namespace Orbita\Site\Domain\Dto\Admin\Vehicle;

use Orbita\Site\Domain\Dto\DtoInterface;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\NotBlank;

class VehicleAdminListDto implements DtoInterface
{
    private ?string $searchRegisterNumber;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageCurrent;

    #[NotBlank]
    #[GreaterThan(0)]
    private ?string $pageRecordsCount;

    public function getSearchRegisterNumber(): ?string
    {
        return $this->searchRegisterNumber;
    }

    public function setSearchRegisterNumber(?string $searchRegisterNumber): void
    {
        $this->searchRegisterNumber = $searchRegisterNumber;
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
