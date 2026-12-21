<?php

declare(strict_types=1);

namespace Dot\Session;

use Dot\Session\Options\SessionOptions;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

use function is_int;
use function time;

class SessionMiddleware implements MiddlewareInterface
{
    public const LAST_ACTIVITY = 'LAST_ACTIVITY';

    public function __construct(
        protected ManagerInterface $sessionManager,
        protected SessionOptions $options,
    ) {
        Container::setDefaultManager($sessionManager);
    }

    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $this->sessionManager->start();

        $storage      = $this->sessionManager->getStorage();
        $now          = time();
        $lastActivity = $storage[self::LAST_ACTIVITY] ?? null;

        if (is_int($lastActivity) && $now - $lastActivity > $this->options->getRememberMeInactive()) {
            $this->sessionManager->destroy();
            $this->sessionManager->expireSessionCookie();
            $this->sessionManager->start();
            $storage = $this->sessionManager->getStorage();
            $storage->clear();
        }

        $storage[self::LAST_ACTIVITY] = $now;

        return $handler->handle($request);
    }
}
