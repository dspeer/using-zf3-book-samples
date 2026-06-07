<?php
namespace ApplicationTest\Route;

use PHPUnit\Framework\TestCase;
use Application\Route\StaticRoute;
use Zend\Http\Request;

class StaticRouteTest extends TestCase
{
    public function testFactory()
    {
        $route = StaticRoute::factory([
            'dir_name'         => '/tmp',
            'template_prefix'  => 'application/index',
            'filename_pattern' => '/[a-zA-Z0-9_\-]+/',
            'defaults'         => ['controller' => 'index'],
        ]);
        $this->assertInstanceOf(StaticRoute::class, $route);
    }

    public function testFactoryWithDefaultsOmitted()
    {
        $route = StaticRoute::factory([
            'dir_name'         => '/tmp',
            'template_prefix'  => 'application/index',
            'filename_pattern' => '/[a-zA-Z0-9_\-]+/',
        ]);
        $this->assertInstanceOf(StaticRoute::class, $route);
    }

    public function testFactoryMissingDirNameThrows()
    {
        $this->expectException(\Zend\Router\Exception\InvalidArgumentException::class);
        StaticRoute::factory([
            'template_prefix'  => 'test',
            'filename_pattern' => '/[a-z]+/',
        ]);
    }

    public function testFactoryMissingTemplatePrefixThrows()
    {
        $this->expectException(\Zend\Router\Exception\InvalidArgumentException::class);
        StaticRoute::factory([
            'dir_name'         => '/tmp',
            'filename_pattern' => '/[a-z]+/',
        ]);
    }

    public function testFactoryMissingFilenamePatternThrows()
    {
        $this->expectException(\Zend\Router\Exception\InvalidArgumentException::class);
        StaticRoute::factory([
            'dir_name'        => '/tmp',
            'template_prefix' => 'test',
        ]);
    }

    public function testFactoryNonArrayThrows()
    {
        $this->expectException(\Zend\Router\Exception\InvalidArgumentException::class);
        StaticRoute::factory('not-an-array');
    }

    public function testMatchReturnsNullForNonExistentFile()
    {
        $route = new StaticRoute('/tmp/nonexistent', 'app', '/[a-zA-Z0-9_\-]+/');
        $request = new Request();
        $request->setUri('http://example.com/somepage');
        $this->assertNull($route->match($request));
    }

    public function testMatchReturnsNullForInvalidSegment()
    {
        $route = new StaticRoute('/tmp', 'app', '/^[a-z]+$/');
        $request = new Request();
        $request->setUri('http://example.com/INVALID_CHARS!!');
        $this->assertNull($route->match($request));
    }

    public function testAssembleProducesUrl()
    {
        $route = new StaticRoute('/tmp', 'app', '/[a-zA-Z0-9_\-]+/');
        $url = $route->assemble(['page' => 'docs/intro']);
        $this->assertSame('/docs/intro', $url);
    }

    public function testAssembleWithoutPageThrows()
    {
        $this->expectException(\Zend\Router\Exception\InvalidArgumentException::class);
        $route = new StaticRoute('/tmp', 'app', '/[a-zA-Z0-9_\-]+/');
        $route->assemble([]);
    }

    public function testGetAssembledParamsAfterAssemble()
    {
        $route = new StaticRoute('/tmp', 'app', '/[a-zA-Z0-9_\-]+/');
        $route->assemble(['page' => 'test']);
        $this->assertSame(['page'], $route->getAssembledParams());
    }

    public function testGetAssembledParamsEmptyInitially()
    {
        $route = new StaticRoute('/tmp', 'app', '/[a-zA-Z0-9_\-]+/');
        $this->assertSame([], $route->getAssembledParams());
    }
}
