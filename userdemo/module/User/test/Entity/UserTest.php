<?php
namespace UserTest\Entity;

use PHPUnit\Framework\TestCase;
use User\Entity\User;

class UserTest extends TestCase
{
    private $user;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->user->getId());
        $this->user->setId(1);
        $this->assertSame(1, $this->user->getId());
    }

    public function testEmailGetterSetter()
    {
        $this->assertNull($this->user->getEmail());
        $this->user->setEmail('user@example.com');
        $this->assertSame('user@example.com', $this->user->getEmail());
    }

    public function testFullNameGetterSetter()
    {
        $this->assertNull($this->user->getFullName());
        $this->user->setFullName('Jane Doe');
        $this->assertSame('Jane Doe', $this->user->getFullName());
    }

    public function testStatusGetterSetter()
    {
        $this->assertNull($this->user->getStatus());
        $this->user->setStatus(User::STATUS_ACTIVE);
        $this->assertSame(User::STATUS_ACTIVE, $this->user->getStatus());
    }

    public function testStatusConstants()
    {
        $this->assertSame(1, User::STATUS_ACTIVE);
        $this->assertSame(2, User::STATUS_RETIRED);
    }

    public function testGetStatusList()
    {
        $list = User::getStatusList();
        $this->assertCount(2, $list);
        $this->assertSame('Active', $list[User::STATUS_ACTIVE]);
        $this->assertSame('Retired', $list[User::STATUS_RETIRED]);
    }

    public function testGetStatusAsStringActive()
    {
        $this->user->setStatus(User::STATUS_ACTIVE);
        $this->assertSame('Active', $this->user->getStatusAsString());
    }

    public function testGetStatusAsStringRetired()
    {
        $this->user->setStatus(User::STATUS_RETIRED);
        $this->assertSame('Retired', $this->user->getStatusAsString());
    }

    public function testGetStatusAsStringUnknown()
    {
        $this->user->setStatus(999);
        $this->assertSame('Unknown', $this->user->getStatusAsString());
    }

    public function testPasswordGetterSetter()
    {
        $this->assertNull($this->user->getPassword());
        $this->user->setPassword('secret');
        $this->assertSame('secret', $this->user->getPassword());
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->user->getDateCreated());
        $this->user->setDateCreated('2024-03-15');
        $this->assertSame('2024-03-15', $this->user->getDateCreated());
    }

    public function testPasswordResetTokenGetterSetter()
    {
        $this->assertNull($this->user->getPasswordResetToken());
        $this->user->setPasswordResetToken('token123');
        $this->assertSame('token123', $this->user->getPasswordResetToken());
    }

    public function testPasswordResetTokenCreationDateGetterSetter()
    {
        $this->assertNull($this->user->getPasswordResetTokenCreationDate());
        $this->user->setPasswordResetTokenCreationDate('2024-03-15 10:00:00');
        $this->assertSame('2024-03-15 10:00:00', $this->user->getPasswordResetTokenCreationDate());
    }
}
