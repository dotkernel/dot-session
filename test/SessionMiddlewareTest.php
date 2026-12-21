<?php

declare(strict_types=1);

namespace DotTest\Session;

use Dot\Session\Options\SessionOptions;
use Dot\Session\SessionMiddleware;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
use Laminas\Session\Storage\ArrayStorage;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

use function time;

class SessionMiddlewareTest extends TestCase
{
    /** @var ArrayStorage<string, mixed> */
    private ArrayStorage $storage;
    private SessionOptions $options;

    protected function setUp(): void
    {
        $this->storage = new ArrayStorage();
        $this->options = new SessionOptions(['rememberMeInactive' => 600]);
    }

    protected function tearDown(): void
    {
        Container::setDefaultManager(null);
    }

    /**
     * @throws Exception
     */
    public function testConstructorSetsDefaultContainerManager(): void
    {
        $sessionManager = $this->createStub(ManagerInterface::class);

        new SessionMiddleware($sessionManager, $this->options);

        $this->assertSame($sessionManager, Container::getDefaultManager());
    }

    /**
     * @throws Exception
     */
    public function testProcessStartsSessionAndReturnsHandlerResponse(): void
    {
        $sessionManager = $this->createMock(ManagerInterface::class);
        $sessionManager->expects($this->once())->method('start');
        $sessionManager->method('getStorage')->willReturn($this->storage);
        $sessionManager->expects($this->never())->method('destroy');

        $response = $this->createStub(ResponseInterface::class);

        $result = (new SessionMiddleware($sessionManager, $this->options))
            ->process($this->createStub(ServerRequestInterface::class), $this->handler($response));

        $this->assertSame($response, $result);
    }

    /**
     * @throws Exception
     */
    public function testProcessWritesLastActivity(): void
    {
        $sessionManager = $this->createStub(ManagerInterface::class);
        $sessionManager->method('getStorage')->willReturn($this->storage);

        $before = time();
        (new SessionMiddleware($sessionManager, $this->options))
            ->process($this->createStub(ServerRequestInterface::class), $this->handler());

        $this->assertIsInt($this->storage[SessionMiddleware::LAST_ACTIVITY]);
        $this->assertGreaterThanOrEqual($before, $this->storage[SessionMiddleware::LAST_ACTIVITY]);
        $this->assertLessThanOrEqual(time(), $this->storage[SessionMiddleware::LAST_ACTIVITY]);
    }

    /**
     * @throws Exception
     */
    public function testProcessKeepsActiveSession(): void
    {
        $this->storage[SessionMiddleware::LAST_ACTIVITY] = time() - 60;
        $this->storage['user']                           = 'alice';

        $sessionManager = $this->createMock(ManagerInterface::class);
        $sessionManager->method('getStorage')->willReturn($this->storage);
        $sessionManager->expects($this->never())->method('destroy');
        $sessionManager->expects($this->never())->method('expireSessionCookie');

        (new SessionMiddleware($sessionManager, $this->options))
            ->process($this->createStub(ServerRequestInterface::class), $this->handler());

        $this->assertSame('alice', $this->storage['user']);
    }

    /**
     * @throws Exception
     */
    public function testProcessDestroysExpiredSession(): void
    {
        $this->storage[SessionMiddleware::LAST_ACTIVITY] = time() - 601;
        $this->storage['user']                           = 'alice';

        $sessionManager = $this->createMock(ManagerInterface::class);
        $sessionManager->method('getStorage')->willReturn($this->storage);
        $sessionManager->expects($this->exactly(2))->method('start');
        $sessionManager->expects($this->once())->method('destroy');
        $sessionManager->expects($this->once())->method('expireSessionCookie');

        $before = time();
        (new SessionMiddleware($sessionManager, $this->options))
            ->process($this->createStub(ServerRequestInterface::class), $this->handler());

        $this->assertFalse(isset($this->storage['user']));
        $this->assertGreaterThanOrEqual($before, $this->storage[SessionMiddleware::LAST_ACTIVITY]);
    }

    /**
     * @throws Exception
     */
    public function testProcessIgnoresNonIntegerLastActivity(): void
    {
        $this->storage[SessionMiddleware::LAST_ACTIVITY] = 'yesterday';

        $sessionManager = $this->createMock(ManagerInterface::class);
        $sessionManager->method('getStorage')->willReturn($this->storage);
        $sessionManager->expects($this->never())->method('destroy');

        (new SessionMiddleware($sessionManager, $this->options))
            ->process($this->createStub(ServerRequestInterface::class), $this->handler());

        $this->assertIsInt($this->storage[SessionMiddleware::LAST_ACTIVITY]);
    }

    /**
     * @throws Exception
     */
    private function handler(?ResponseInterface $response = null): RequestHandlerInterface
    {
        $handler = $this->createStub(RequestHandlerInterface::class);
        $handler->method('handle')->willReturn($response ?? $this->createStub(ResponseInterface::class));

        return $handler;
    }
}
