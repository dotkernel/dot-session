<?php

declare(strict_types=1);

namespace Dot\Session;

use Dot\Session\Factory\SessionMiddlewareFactory;
use Dot\Session\Factory\SessionOptionsFactory;
use Dot\Session\Options\SessionOptions;
use Laminas\Session\ConfigProvider as LaminasSessionConfigProvider;
use Laminas\Session\Storage\SessionArrayStorage;

class ConfigProvider
{
    /**
     * @return array<string, mixed>
     */
    public function __invoke(): array
    {
        return [
            'dependencies'       => $this->getDependencyConfig(),
            'session_manager'    => [
                'validators' => [
                    'classes' => [],
                    'options' => [],
                ],
                'options'    => [],
            ],
            'session_storage'    => [
                'type' => SessionArrayStorage::class,
            ],
            'session_containers' => [],
        ];
    }

    /**
     * Returns the dependency config of laminas-session, with the dot-session services added.
     *
     * @return array<string, mixed>
     */
    public function getDependencyConfig(): array
    {
        $dependencies = (new LaminasSessionConfigProvider())->getDependencyConfig();

        $dependencies['factories'][SessionOptions::class]    = SessionOptionsFactory::class;
        $dependencies['factories'][SessionMiddleware::class] = SessionMiddlewareFactory::class;

        return $dependencies;
    }
}
