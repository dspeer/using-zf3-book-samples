<?php
namespace Shared;

use Zend\Mvc\Application;
use Zend\Stdlib\ArrayUtils;

/**
 * Shared application bootstrap logic used by all sample applications.
 *
 * Usage from public/index.php:
 *   chdir(dirname(__DIR__));
 *   require __DIR__ . '/../vendor/autoload.php';
 *   \Shared\Bootstrap::init(dirname(__DIR__));
 */
class Bootstrap
{
    /**
     * Initializes and runs the ZF3 application.
     *
     * Assumes the autoloader is already loaded and chdir() has been called.
     *
     * @param string $baseDir The application root directory.
     */
    public static function init($baseDir)
    {
        // Decline static file requests back to the PHP built-in webserver
        if (php_sapi_name() === 'cli-server') {
            $path = realpath($baseDir . '/public' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
            if (isset($_SERVER['SCRIPT_FILENAME']) && $_SERVER['SCRIPT_FILENAME'] !== $path && is_file($path)) {
                return false;
            }
            unset($path);
        }

        if (!class_exists(Application::class)) {
            throw new \RuntimeException(
                "Unable to load application.\n"
                . "- Type `composer install` if you are developing locally.\n"
                . "- Type `vagrant ssh -c 'composer install'` if you are using Vagrant.\n"
                . "- Type `docker-compose run zf composer install` if you are using Docker.\n"
            );
        }

        // Retrieve configuration
        $appConfig = require $baseDir . '/config/application.config.php';
        if (file_exists($baseDir . '/config/development.config.php')) {
            $appConfig = ArrayUtils::merge($appConfig, require $baseDir . '/config/development.config.php');
        }

        // Run the application!
        Application::init($appConfig)->run();
    }
}
