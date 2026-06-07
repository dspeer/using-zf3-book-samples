<?php
namespace Shared;

/**
 * Base Module class that provides the default getConfig() implementation
 * used across all sample applications.
 */
class Module
{
    const VERSION = '3.0.0dev';

    /**
     * Path to the module config file. Subclasses may override.
     * @var string
     */
    protected $configPath = '';

    /**
     * Constructor.
     * @param string $configPath The path to module.config.php (typically __DIR__ . '/../config/module.config.php').
     */
    public function __construct($configPath = '')
    {
        $this->configPath = $configPath;
    }

    public function getConfig()
    {
        if ($this->configPath) {
            return include $this->configPath;
        }
        return [];
    }
}
