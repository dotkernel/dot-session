# Upgrading from 5.x

Version 6 uses laminas-session version 3. This page lists the changes that can break your application, and how to fix them.

## Update the requirement

```shell
composer require dotkernel/dot-session:^6.0
```

If Composer cannot install, another package in your application possibly still requires laminas-session version 2. Upgrade that package, or stay on dot-session 5.x.

## Changes that can break code

| Change | Symptom | Fix |
| --- | --- | --- |
| laminas-session `^3.0` | Composer cannot install with other packages that need laminas-session 2 | Upgrade those packages, or stay on dot-session 5.x |
| `session_manager.validators` has a new shape | `TypeError: array_merge(): Argument #2 must be of type array, null given` | Change `'validators' => [A::class]` to `'validators' => ['classes' => [A::class]]` |
| `SessionManager` is `final` in laminas-session 3 | `Class "Laminas\Session\SessionManager" is declared "final" and cannot be doubled`, or an error when you extend it | Type against `Laminas\Session\ManagerInterface` |
| The `SessionMiddleware` constructor takes `ManagerInterface` | A subclass uses the removed property `$defaultSessionManager` | Use `$sessionManager` |
| The inactivity timeout works again | Users are logged out after `rememberMeInactive` seconds of inactivity | Set `dot_session.rememberMeInactive` to the necessary value |
| The middleware starts the session | A session cookie is sent on requests that did not use the session before | Pipe the middleware only on the routes that need a session |
| `ConfigProvider` includes the laminas-session services | The `Id` validator is active, and the containers in `session_containers` are created | Remove your own duplicate registrations |

## Session validators

Before:

```php
return [
    'session_manager' => [
        'validators' => [
            \Laminas\Session\Validator\HttpUserAgent::class,
        ],
    ],
];
```

After:

```php
return [
    'session_manager' => [
        'validators' => [
            'classes' => [
                \Laminas\Session\Validator\HttpUserAgent::class,
            ],
        ],
    ],
];
```

## Session manager type

Before:

```php
class ExampleService
{
    public function __construct(
        private \Laminas\Session\SessionManager $session,
    ) {
    }
}
```

After:

```php
class ExampleService
{
    public function __construct(
        private \Laminas\Session\ManagerInterface $session,
    ) {
    }
}
```

## SessionMiddleware subclasses

Before:

```php
class MySessionMiddleware extends \Dot\Session\SessionMiddleware
{
    public function getManager(): \Laminas\Session\SessionManager
    {
        return $this->defaultSessionManager;
    }
}
```

After:

```php
class MySessionMiddleware extends \Dot\Session\SessionMiddleware
{
    public function getManager(): \Laminas\Session\ManagerInterface
    {
        return $this->sessionManager;
    }
}
```

## Inactivity timeout

From version 5.4.0 to 5.9.0, the middleware did not write `LAST_ACTIVITY`, so the `rememberMeInactive` option had no effect. Version 6 writes it again. After the upgrade, a session that is inactive for more than `rememberMeInactive` seconds is destroyed. The default is 1800 seconds.

## Exceptions

The factories now throw `Dot\Session\Exception\RuntimeException`. This class extends `\RuntimeException`, so code that catches `\Exception` still works. You can also catch `Dot\Session\Exception\ExceptionInterface`.
