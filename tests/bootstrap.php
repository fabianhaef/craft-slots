<?php

/**
 * PHPUnit Bootstrap File
 *
 * Sets up the testing environment
 */

// Define test environment
define('CRAFT_TESTS_PATH', __DIR__);
define('CRAFT_STORAGE_PATH', __DIR__ . '/_craft/storage');
define('CRAFT_TEMPLATES_PATH', __DIR__ . '/_craft/templates');
define('CRAFT_CONFIG_PATH', __DIR__ . '/_craft/config');
define('CRAFT_MIGRATIONS_PATH', __DIR__ . '/_craft/migrations');
define('CRAFT_TRANSLATIONS_PATH', __DIR__ . '/_craft/translations');
define('CRAFT_VENDOR_PATH', dirname(__DIR__) . '/vendor');
define('CRAFT_BASE_PATH', dirname(__DIR__));

// Load Composer autoloader. This worktree's vendor/ is a symlink to the
// harness's shared vendor/, whose autoloader doesn't include this path
// repository's own autoload-dev mapping (anvildev\slots\tests\ -> tests/)
// — only "autoload" gets merged for a path-repo dependency, not
// "autoload-dev" — so register it by hand, pointed at this checkout's
// own tests/, not whichever one composer last generated against.
//
// require (not require_once): PHPUnit's own bootstrap loader has already
// required autoload.php once by the time this runs, so require_once
// here would return `true`, not the loader instance — and
// ComposerAutoloaderInit*::getLoader() is idempotent (PHP's own
// require_once guard inside that generated file prevents a real double
// registration), so calling it again is safe.
$loader = require CRAFT_VENDOR_PATH . '/autoload.php';
$loader->setPsr4('anvildev\\slots\\tests\\', [__DIR__]);

// Define YII_DEBUG for testing
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

// Load Yii
require_once CRAFT_VENDOR_PATH . '/yiisoft/yii2/Yii.php';

// Create a minimal Yii application for testing
$config = [
    'id' => 'craft-test',
    'basePath' => CRAFT_BASE_PATH,
    'vendorPath' => CRAFT_VENDOR_PATH,
    'components' => [
        'i18n' => [
            'class' => 'yii\i18n\I18N',
            'translations' => [
                'slots' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => CRAFT_BASE_PATH . '/src/translations',
                ],
            ],
        ],
    ],
];

new yii\console\Application($config);

// PHP 8.4 deprecates implicitly-nullable parameters (`Foo $bar = null`), and
// craftcms/cms is not yet clean — craft\console\Controller::output() is one.
// Yii's error handler promotes any *reported* deprecation to an ErrorException,
// so merely loading a class that extends Craft's console controller aborts the
// test instead of running it.
//
// Report everything except engine deprecations. Warnings, notices and
// E_USER_DEPRECATED still fail the suite, so this hides third-party noise
// without weakening our own checks. Remove once craftcms/cms is PHP 8.4-clean.
//
// This is deliberately here rather than in phpunit.xml's <php> block: PHPUnit
// applies that block after loading the bootstrap, so a value set there wins.
error_reporting(E_ALL & ~E_DEPRECATED);
