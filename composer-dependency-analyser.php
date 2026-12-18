<?php

declare(strict_types=1);

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;

$config = (new Configuration())
    ->addPathToExclude(__DIR__ . '/tests')
;

// PHP 8.3 added the Override attribute, and PHP 8.2 doesn't load an attribute's class unless reflection asks for an instance.
// The analyser reports the class as unknown on 8.2, and an unconditional ignore as unused on later versions.
if (PHP_VERSION_ID < 80300) {
    $config->ignoreUnknownClasses(['Override']);
}

return $config;
