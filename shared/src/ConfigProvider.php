<?php
namespace Shared;

/**
 * Provides the shared application.config.php structure used by all sample apps.
 */
class ConfigProvider
{
    /**
     * Returns the standard application config array.
     *
     * @param string $configDir Absolute path to the config/ directory (use realpath(__DIR__)).
     * @param array  $modules   Array of module names to load.
     * @return array
     */
    public static function getApplicationConfig($configDir, array $modules)
    {
        return [
            'modules' => $modules,

            'module_listener_options' => [
                'module_paths' => [
                    './module',
                    './vendor',
                ],

                'config_glob_paths' => [
                    $configDir . '/autoload/{{,*.}global,{,*.}local}.php',
                ],

                'config_cache_enabled' => true,
                'config_cache_key' => 'application.config.cache',
                'module_map_cache_enabled' => true,
                'module_map_cache_key' => 'application.module.cache',
                'cache_dir' => 'data/cache/',
            ],
        ];
    }
}
