<?php

declare(strict_types=1);

namespace Dot\Session\Factory;

use Dot\Session\Exception\RuntimeException;
use Dot\Session\Options\SessionOptions;
use Dot\Session\SessionMiddleware;
use Laminas\Session\Container;
use Laminas\Session\ManagerInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

class SessionMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws RuntimeException
     */
    public function __invoke(ContainerInterface $container): SessionMiddleware
    {
        $sessionManager = $container->has(ManagerInterface::class)
            ? $container->get(ManagerInterface::class)
            : Container::getDefaultManager();

        if (! $sessionManager instanceof ManagerInterface) {
            throw new RuntimeException('Unable to find ' . ManagerInterface::class);
        }

        $options = $container->get(SessionOptions::class);

        if (! $options instanceof SessionOptions) {
            throw new RuntimeException('Unable to find ' . SessionOptions::class);
        }

        return new SessionMiddleware(
            $sessionManager,
            $options
        );
    }
}
