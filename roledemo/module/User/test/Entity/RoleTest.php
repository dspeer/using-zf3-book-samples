<?php
namespace UserTest\Entity;

use PHPUnit\Framework\TestCase;
use User\Entity\Role;
use User\Entity\Permission;

class RoleTest extends TestCase
{
    private $role;

    protected function setUp(): void
    {
        $this->role = new Role();
    }

    public function testConstructorInitializesCollections()
    {
        $this->assertCount(0, $this->role->getParentRoles());
        $this->assertCount(0, $this->role->getChildRoles());
        $this->assertCount(0, $this->role->getPermissions());
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->role->getId());
        $this->role->setId(1);
        $this->assertSame(1, $this->role->getId());
    }

    public function testNameGetterSetter()
    {
        $this->assertNull($this->role->getName());
        $this->role->setName('Administrator');
        $this->assertSame('Administrator', $this->role->getName());
    }

    public function testDescriptionGetterSetter()
    {
        $this->assertNull($this->role->getDescription());
        $this->role->setDescription('Full access role');
        $this->assertSame('Full access role', $this->role->getDescription());
    }

    public function testDateCreatedGetterSetter()
    {
        $this->assertNull($this->role->getDateCreated());
        $this->role->setDateCreated('2024-01-01');
        $this->assertSame('2024-01-01', $this->role->getDateCreated());
    }

    public function testAddParentReturnsFalseForSelf()
    {
        $this->role->setId(1);
        $self = $this->role;
        $result = $this->role->addParent($self);
        $this->assertFalse($result);
    }

    public function testAddParentAddsRoleAndSetsChild()
    {
        $parent = new Role();
        $parent->setId(2);
        $this->role->setId(1);

        $result = $this->role->addParent($parent);
        $this->assertTrue($result);
        $this->assertCount(1, $this->role->getParentRoles());
        $this->assertTrue($parent->getChildRoles()->contains($this->role));
    }

    public function testAddParentReturnsFalseIfAlreadyParent()
    {
        $parent = new Role();
        $parent->setId(2);
        $this->role->setId(1);

        $this->role->addParent($parent);
        $result = $this->role->addParent($parent);
        $this->assertFalse($result);
        $this->assertCount(1, $this->role->getParentRoles());
    }

    public function testHasParent()
    {
        $parent = new Role();
        $parent->setId(2);
        $this->role->setId(1);

        $this->assertFalse($this->role->hasParent($parent));
        $this->role->addParent($parent);
        $this->assertTrue($this->role->hasParent($parent));
    }

    public function testClearParentRoles()
    {
        $parent = new Role();
        $parent->setId(2);
        $this->role->setId(1);
        $this->role->addParent($parent);

        $this->assertCount(1, $this->role->getParentRoles());
        $this->role->clearParentRoles();
        $this->assertCount(0, $this->role->getParentRoles());
    }
}
