<?php

declare(strict_types=1);

namespace Dot\Session\Factory;

use Dot\Session\Exception\RuntimeException;
use Dot\Session\Options\SessionOptions;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function is_array;

class SessionOptionsFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws RuntimeException
     */
    public function __invoke(ContainerInterface $container): SessionOptions
    {
        if (! $container->has('config')) {
            throw new RuntimeException('Unable to find config');
        }

        $config = $container->get('config');

        if (! isset($config['dot_session']) || ! is_array($config['dot_session'])) {
            throw new RuntimeException('Unable to find dot_session config');
        }

        return new SessionOptions($config['dot_session']);
    }
}
