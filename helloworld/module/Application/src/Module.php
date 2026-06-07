<?php
namespace Application;

use Shared\Module as SharedModule;

class Module extends SharedModule
{
    public function getConfig()
    {
        return include __DIR__ . '/../config/module.config.php';
    }
}
