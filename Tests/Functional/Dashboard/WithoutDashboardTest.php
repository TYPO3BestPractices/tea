<?php

declare(strict_types=1);

namespace TTN\Tea\Tests\Functional\Dashboard;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TTN\Tea\Domain\Repository\TeaRepository;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Ensures that the extension keeps working if EXT:dashboard is not active, as the dashboard is only suggested.
 *
 * Note: In the test setup, the dashboard package is still installed (as a dev dependency) and therefore autoloadable.
 * This test covers the dashboard not being active. It cannot cover the dashboard package being absent completely.
 */
#[CoversNothing]
final class WithoutDashboardTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['ttn/tea'];

    protected bool $initializeDatabase = false;

    #[Test]
    public function dashboardIsNotLoaded(): void
    {
        self::assertFalse(ExtensionManagementUtility::isLoaded('dashboard'));
    }

    #[Test]
    #[IgnoreDeprecations]
    public function containerProvidesRepositoryWithoutDashboard(): void
    {
        self::assertInstanceOf(TeaRepository::class, $this->get(TeaRepository::class));
    }
}
