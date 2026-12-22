<?php

declare(strict_types=1);

namespace DotTest\Session;

use Dot\Session\ConfigProvider;
use Dot\Session\Factory\SessionMiddlewareFactory;
use Dot\Session\Factory\SessionOptionsFactory;
use Dot\Session\Options\SessionOptions;
use Dot\Session\SessionMiddleware;
use Laminas\Session\Config\ConfigInterface;
use Laminas\Session\ManagerInterface;
use Laminas\Session\Service\ContainerAbstractServiceFactory;
use Laminas\Session\SessionManager;
use Laminas\Session\Storage\StorageInterface;
use Laminas\Session\Validator\Id;
use PHPUnit\Framework\TestCase;

class ConfigProviderTest extends TestCase
{
    /** @var array<string, mixed> */
    protected array $config;

    protected function setUp(): void
    {
        $this->config = (new ConfigProvider())();
    }

    public function testHasDependencies(): void
    {
        $this->assertArrayHasKey('dependencies', $this->config);
    }

    public function testDependenciesHasFactories(): void
    {
        $dependencies = $this->dependencies();
        $this->assertArrayHasKey('factories', $dependencies);
        $this->assertIsArray($dependencies['factories']);
        $this->assertArrayHasKey(ConfigInterface::class, $dependencies['factories']);
        $this->assertArrayHasKey(ManagerInterface::class, $dependencies['factories']);
        $this->assertArrayHasKey(StorageInterface::class, $dependencies['factories']);
        $this->assertSame(SessionOptionsFactory::class, $dependencies['factories'][SessionOptions::class]);
        $this->assertSame(SessionMiddlewareFactory::class, $dependencies['factories'][SessionMiddleware::class]);
    }

    public function testDependenciesHasAliases(): void
    {
        $dependencies = $this->dependencies();
        $this->assertArrayHasKey('aliases', $dependencies);
        $this->assertIsArray($dependencies['aliases']);
        $this->assertSame(ManagerInterface::class, $dependencies['aliases'][SessionManager::class]);
    }

    public function testDependenciesIncludeLaminasSessionServices(): void
    {
        $dependencies = $this->dependencies();
        $this->assertIsArray($dependencies['factories']);
        $this->assertArrayHasKey(Id::class, $dependencies['factories']);
        $this->assertIsArray($dependencies['abstract_factories']);
        $this->assertContains(ContainerAbstractServiceFactory::class, $dependencies['abstract_factories']);
    }

    public function testSessionManagerValidatorsHaveClassesShape(): void
    {
        $this->assertSame(
            [
                'validators' => [
                    'classes' => [],
                    'options' => [],
                ],
                'options'    => [],
            ],
            $this->config['session_manager']
        );
    }

    public function testConfigHasSessionStorage(): void
    {
        $this->assertArrayHasKey('session_storage', $this->config);
        $this->assertIsArray($this->config['session_storage']);
        $this->assertArrayHasKey('type', $this->config['session_storage']);
        $this->assertNotEmpty($this->config['session_storage']['type']);
    }

    /**
     * @return array<mixed>
     */
    private function dependencies(): array
    {
        $dependencies = $this->config['dependencies'];
        $this->assertIsArray($dependencies);

        return $dependencies;
    }
}
