<?php

declare(strict_types=1);

namespace TTN\Tea\Tests\Functional\Dashboard\Provider;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TTN\Tea\Dashboard\Provider\TeaListDataProvider;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(TeaListDataProvider::class)]
final class TeaListDataProviderTest extends FunctionalTestCase
{
    private const FIXTURES_PATH = __DIR__ . '/Fixtures';

    protected array $testExtensionsToLoad = ['ttn/tea'];

    protected array $coreExtensionsToLoad = ['typo3/cms-dashboard'];

    private TeaListDataProvider $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->get(TeaListDataProvider::class);
    }

    #[Test]
    public function isListDataProvider(): void
    {
        self::assertInstanceOf(ListDataProviderInterface::class, $this->subject);
    }

    #[Test]
    #[IgnoreDeprecations]
    public function getItemsForNoTeasReturnsEmptyArray(): void
    {
        self::assertSame([], $this->subject->getItems());
    }

    #[Test]
    // @todo The "Validate" attributes of the model trigger an Extbase
    //   deprecation on TYPO3 14.3.
    #[IgnoreDeprecations]
    public function getItemsReturnsTitlesOfTeasFromAllPages(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/getItems/TwoTeasWithDifferentPids.csv');

        $items = $this->subject->getItems();

        self::assertCount(2, $items);
        self::assertContains('Assam', $items);
        self::assertContains('Darjeeling', $items);
    }
}
