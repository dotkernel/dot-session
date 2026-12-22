<?php

declare(strict_types=1);

namespace DotTest\Session\Factory;

use Dot\Session\Exception\ExceptionInterface;
use Dot\Session\Exception\RuntimeException;
use Dot\Session\Factory\SessionOptionsFactory;
use Dot\Session\Options\SessionOptions;
use Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

class SessionOptionsFactoryTest extends TestCase
{
    private ContainerInterface&MockObject $container;

    /**
     * @throws \PHPUnit\Framework\MockObject\Exception
     */
    protected function setUp(): void
    {
        $this->container = $this->createMock(ContainerInterface::class);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testWillNotInstantiateWithoutConfig(): void
    {
        $this->container->expects($this->once())
            ->method('has')
            ->with('config')
            ->willReturn(false);

        $this->expectExceptionMessage('Unable to find config');
        $this->expectException(RuntimeException::class);
        (new SessionOptionsFactory())($this->container);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testWillNotInstantiateWithoutDotSessionConfig(): void
    {
        $this->container->expects($this->once())
            ->method('has')
            ->with('config')
            ->willReturn(true);

        $this->container->expects($this->once())
            ->method('get')
            ->with('config')
            ->willReturn([]);

        $this->expectExceptionMessage('Unable to find dot_session config');
        $this->expectException(RuntimeException::class);
        (new SessionOptionsFactory())($this->container);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testFactoriesThrowPackageException(): void
    {
        $this->container->expects($this->once())->method('has')->willReturn(false);

        try {
            (new SessionOptionsFactory())($this->container);
            $this->fail('The factory did not throw an exception');
        } catch (Exception $exception) {
            $this->assertInstanceOf(ExceptionInterface::class, $exception);
        }
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function testWillInstantiate(): void
    {
        $this->container->expects($this->once())
            ->method('has')
            ->with('config')
            ->willReturn(true);

        $this->container->method('get')->willReturn([
            'dot_session' => [
                'rememberMeInactive' => 120,
            ],
        ]);

        $options = (new SessionOptionsFactory())($this->container);

        $this->assertSame(SessionOptions::class, $options::class);
        $this->assertSame(120, $options->getRememberMeInactive());
    }
}
