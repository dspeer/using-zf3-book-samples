<?php
namespace UserTest\Entity;

use PHPUnit\Framework\TestCase;
use User\Entity\Permission;

class PermissionTest extends TestCase
{
    private $permission;

    protected function setUp(): void
    {
        $this->permission = new Permission();
    }

    public function testConstructorInitializesRolesCollection()
    {
        $this->assertCount(0, $this->permission->getRoles());
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->permission->getId());
        $this->permission->setId(1);
        $this->assertSame(1, $this->permission->getId());
    }

    public function testNameGetterSetter()
    {
        $this->assertNull($this->permission->getName());
        $this->permission->setName('user.manage');
        $this->assertSame('user.manage', $this->permission->getName());
    }

    public function testDescriptionGetterSetter()
    {
        $this->assertNull($this->permission->getDescription());
        $this->permission->setDescription('Manage users');
        $this->assertSame('Manage users', $this->permission->getDescription());
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->permission->getDateCreated());
        $this->permission->setDateCreated('2024-05-20');
        $this->assertSame('2024-05-20', $this->permission->getDateCreated());
    }
}
