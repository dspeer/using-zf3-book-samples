<?php
namespace UserTest\Entity;

use PHPUnit\Framework\TestCase;
use User\Entity\User;
use User\Entity\Role;

class UserTest extends TestCase
{
    private $user;

    protected function setUp(): void
    {
        $this->user = new User();
    }

    public function testConstructorInitializesRolesCollection()
    {
        $this->assertCount(0, $this->user->getRoles());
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
        $this->user->setEmail('admin@example.com');
        $this->assertSame('admin@example.com', $this->user->getEmail());
    }

    public function testFullNameGetterSetter()
    {
        $this->assertNull($this->user->getFullName());
        $this->user->setFullName('Admin');
        $this->assertSame('Admin', $this->user->getFullName());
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
        $this->assertArrayHasKey(User::STATUS_ACTIVE, $list);
        $this->assertArrayHasKey(User::STATUS_RETIRED, $list);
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
        $this->user->setStatus(99);
        $this->assertSame('Unknown', $this->user->getStatusAsString());
    }

    public function testPasswordGetterSetter()
    {
        $this->assertNull($this->user->getPassword());
        $this->user->setPassword('hashed_pw');
        $this->assertSame('hashed_pw', $this->user->getPassword());
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->user->getDateCreated());
        $this->user->setDateCreated('2024-01-01');
        $this->assertSame('2024-01-01', $this->user->getDateCreated());
    }

    public function testPasswordResetTokenGetterSetter()
    {
        $this->assertNull($this->user->getPasswordResetToken());
        $this->user->setPasswordResetToken('abc123');
        $this->assertSame('abc123', $this->user->getPasswordResetToken());
    }

    public function testPasswordResetTokenCreationDateGetterSetter()
    {
        $this->assertNull($this->user->getPasswordResetTokenCreationDate());
        $this->user->setPasswordResetTokenCreationDate('2024-06-01');
        $this->assertSame('2024-06-01', $this->user->getPasswordResetTokenCreationDate());
    }

    public function testAddRole()
    {
        $role = new Role();
        $role->setName('Administrator');
        $this->user->addRole($role);
        $this->assertCount(1, $this->user->getRoles());
    }

    public function testGetRolesAsString()
    {
        $role1 = new Role();
        $role1->setName('Administrator');
        $role2 = new Role();
        $role2->setName('Guest');
        $this->user->addRole($role1);
        $this->user->addRole($role2);
        $this->assertSame('Administrator, Guest', $this->user->getRolesAsString());
    }

    public function testGetRolesAsStringSingleRole()
    {
        $role = new Role();
        $role->setName('Admin');
        $this->user->addRole($role);
        $this->assertSame('Admin', $this->user->getRolesAsString());
    }

    public function testGetRolesAsStringEmpty()
    {
        $this->assertSame('', $this->user->getRolesAsString());
    }
}
