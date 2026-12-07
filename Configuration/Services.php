<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use TTN\Tea\Dashboard\Provider\TeaListDataProvider;
use TYPO3\CMS\Dashboard\Widgets\ListWidget;

// The general service configuration is in Services.yaml. This file only contains what YAML cannot express: the
// conditional registration of the dashboard widget.
return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator
        ->services()
        ->defaults()
        ->autowire()
        ->autoconfigure();

    // EXT:dashboard is only suggested. Without it, the classes below do not exist and must not be registered.
    if (class_exists(ListWidget::class)) {
        $services->set(TeaListDataProvider::class);

        $services
            ->set('dashboard.widget.tea.teaList', ListWidget::class)
            ->arg('$dataProvider', service(TeaListDataProvider::class))
            ->tag(
                'dashboard.widget',
                [
                    'identifier' => 'tea-list',
                    'groupNames' => 'tea',
                    'title' => 'LLL:EXT:tea/Resources/Private/Language/locallang_dashboard.xlf:widget.teaList.title',
                    'description' => 'LLL:EXT:tea/Resources/Private/Language/locallang_dashboard.xlf:widget.teaList.description',
                    'iconIdentifier' => 'tx-tea',
                    'height' => 'medium',
                    'width' => 'medium',
                ],
            );
    }
};
