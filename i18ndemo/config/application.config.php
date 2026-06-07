<?php

use Shared\ConfigProvider;

return ConfigProvider::getApplicationConfig(
    realpath(__DIR__),
    require __DIR__ . '/modules.config.php'
);
