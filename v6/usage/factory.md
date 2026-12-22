# Method #1: Factory

## Step 1: Create a factory that retrieves the session manager from the container

```php
class ExampleFactory
{
    public function __invoke(\Psr\Container\ContainerInterface $container): \App\Service\ExampleService
    {
        return new \App\Service\ExampleService(
            $container->get(\Laminas\Session\ManagerInterface::class)
        );
    }
}
```

## Step 2: Register the factory

Open the ConfigProvider of the module where your service resides.

Add a new entry under `factories`, where the key is your service's FQCN and the value is your factory's FQCN.

See the below example for a better understanding of the file structure.

```php
class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => $this->getDependencies(),
        ];
    }

    public function getDependencies(): array
    {
        return [
            'factories' => [
                ExampleService::class => ExampleFactory::class,
            ],
        ];
    }
}
```

## Step 3: Access through your Service

```php
class ExampleService
{
    public function __construct(
        private \Laminas\Session\ManagerInterface $session,
    ) {
    }
}
```

> In laminas-session 3, `Laminas\Session\SessionManager` is a `final` class. Type your code with `Laminas\Session\ManagerInterface`, so that you can replace the session manager in tests.
