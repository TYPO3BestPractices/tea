<?php

declare(strict_types=1);

namespace TTN\Tea\Dashboard\Provider;

use TTN\Tea\Domain\Repository\TeaRepository;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;

/**
 * Provides the titles of all teas (from all pages) for the list widget in the dashboard.
 *
 * This class depends on EXT:dashboard, which is only suggested. Therefore, it is excluded from the automatic service
 * loading and registered in `Configuration/Services.php` only if EXT:dashboard is available.
 */
final readonly class TeaListDataProvider implements ListDataProviderInterface
{
    public function __construct(private TeaRepository $teaRepository) {}

    /**
     * @return list<string>
     */
    public function getItems(): array
    {
        $titles = [];
        foreach ($this->teaRepository->findAllFromAllPages() as $tea) {
            $titles[] = $tea->getTitle();
        }

        return $titles;
    }
}
