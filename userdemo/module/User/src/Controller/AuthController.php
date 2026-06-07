<?php
namespace User\Controller;

use Shared\Controller\AuthController as SharedAuthController;
use User\Form\LoginForm;

/**
 * This controller is responsible for letting the user to log in and log out.
 */
class AuthController extends SharedAuthController
{
    /**
     * Constructor.
     */
    public function __construct($entityManager, $authManager, $userManager)
    {
        parent::__construct($entityManager, $authManager, $userManager, LoginForm::class);
    }
}
