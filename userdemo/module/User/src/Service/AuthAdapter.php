<?php
namespace User\Service;

use Shared\Service\AuthAdapter as SharedAuthAdapter;

/**
 * Adapter used for authenticating user. Extends the shared AuthAdapter.
 */
class AuthAdapter extends SharedAuthAdapter
{
    /**
     * Constructor.
     */
    public function __construct($entityManager)
    {
        parent::__construct($entityManager, \User\Entity\User::class);
    }
}
