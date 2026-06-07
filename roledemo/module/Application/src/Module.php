<?php
namespace Application;

use Shared\Module as SharedModule;
use Zend\Mvc\MvcEvent;
use Zend\Session\SessionManager;

class Module extends SharedModule
{
    public function getConfig()
    {
        return include __DIR__ . '/../config/module.config.php';
    }

    /**
     * This method is called once the MVC bootstrapping is complete.
     */
    public function onBootstrap(MvcEvent $event)
    {
        $application = $event->getApplication();
        $serviceManager = $application->getServiceManager();

        $sessionManager = $serviceManager->get(SessionManager::class);
    }
}
