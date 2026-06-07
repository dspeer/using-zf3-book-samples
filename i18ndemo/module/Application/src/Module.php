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

        $container = $serviceManager->get('I18nSessionContainer');

        $languageId = 'en_US';
        if (isset($container->languageId))
            $languageId = $container->languageId;

        \Locale::setDefault($languageId);

        $translator = $event->getApplication()->getServiceManager()->get('MvcTranslator');
        $translator->addTranslationFile(
            'phpArray',
            './vendor/zendframework/zend-i18n-resources/languages/' . substr($languageId, 0, 2) . '/Zend_Validate.php',
            'default',
            $languageId
        );
        $translator->addTranslationFilePattern(
            'phpArray',
            './data/language',
            '%s.php',
            'default'
        );

        \Zend\Validator\AbstractValidator::setDefaultTranslator(new \Zend\Mvc\I18n\Translator($translator));
    }
}
