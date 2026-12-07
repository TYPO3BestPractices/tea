<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

ExtensionManagementUtility::addStaticFile('tea', 'Configuration/TypoScript', 'Tea');
ExtensionManagementUtility::addStaticFile(
    'tea',
    'Configuration/TypoScript/Frontend/',
    'Tea frontend (optional)',
);
