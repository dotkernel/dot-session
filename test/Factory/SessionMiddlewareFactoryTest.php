<?php

declare(strict_types=1);

namespace DotTest\Session\Factory;

use Dot\Session\Exception\RuntimeException;
use Dot\Session\Factory\SessionMiddlewareFactory;
use Dot\Session\Options\SessionOptions;
use Dot\Session\SessionMiddleware;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

class SessionMiddlewareFactoryTest extends TestCase
{
    private ContainerInterface&MockObject $container;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->container = $this->createMock(ContainerInterface::class);
    }

    protected function tearDown(): void
    {
        Container::setDefaultManager(null);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Exception
     * @throws NotFoundExceptionInterface
     */
    public function testWillInstantiateWithDefaultManager(): void
    {
        $defaultManager = $this->createStub(ManagerInterface::class);
        Container::setDefaultManager($defaultManager);

        $this->container->expects($this->once())->method('has')
            ->with(ManagerInterface::class)
            ->willReturn(false);

        $this->container->expects($this->once())->method('get')
            ->with(SessionOptions::class)
            ->willReturn(new SessionOptions());

        $middleware = (new SessionMiddlewareFactory())($this->container);

        $this->assertSame(SessionMiddleware::class, $middleware::class);
        $this->assertSame($defaultManager, Container::getDefaultManager());
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Exception
     * @throws NotFoundExceptionInterface
     */
    public function testWillInstantiateWithManagerInterface(): void
    {
        $sessionManager = $this->createStub(ManagerInterface::class);
        $this->container->expects($this->once())->method('has')
            ->with(ManagerInterface::class)
            ->willReturn(true);

        $this->container->method('get')
            ->willReturnMap([
                [ManagerInterface::class, $sessionManager],
                [SessionOptions::class, new SessionOptions()],
            ]);

        $middleware = (new SessionMiddlewareFactory())($this->container);

        $this->assertSame(SessionMiddleware::class, $middleware::class);
        $this->assertSame($sessionManager, Container::getDefaultManager());
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testWillThrowWhenManagerIsInvalid(): void
    {
        $this->container->expects($this->once())->method('has')
            ->with(ManagerInterface::class)
            ->willReturn(true);

        $this->container->expects($this->once())->method('get')
            ->with(ManagerInterface::class)
            ->willReturn(new SessionOptions());

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to find ' . ManagerInterface::class);
        (new SessionMiddlewareFactory())($this->container);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws Exception
     * @throws NotFoundExceptionInterface
     */
    public function testWillThrowWhenOptionsAreMissing(): void
    {
        Container::setDefaultManager($this->createStub(ManagerInterface::class));

        $this->container->expects($this->once())->method('has')
            ->with(ManagerInterface::class)
            ->willReturn(false);

        $this->container->expects($this->once())->method('get')
            ->with(SessionOptions::class)
            ->willReturn(null);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to find ' . SessionOptions::class);
        (new SessionMiddlewareFactory())($this->container);
    }
}
