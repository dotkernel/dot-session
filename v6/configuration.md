# Configuration

## Register the ConfigProvider

Add the following line to `config/config.php`:

```php
\Dot\Session\ConfigProvider::class,
```

The `ConfigProvider` of dot-session includes the dependency config of `Laminas\Session\ConfigProvider`. You do not have to register the laminas-session `ConfigProvider` separately. It registers these services:

- `Laminas\Session\Config\ConfigInterface`, `Laminas\Session\ManagerInterface` and `Laminas\Session\Storage\StorageInterface`.
- The alias `Laminas\Session\SessionManager` to `Laminas\Session\ManagerInterface`.
- The session validators `Id`, `HttpUserAgent` and `RemoteAddr`.
- The abstract factory that creates the containers listed in `session_containers`.
- `Dot\Session\Options\SessionOptions` and `Dot\Session\SessionMiddleware`.

## Register the middleware

Add the following line to `config/pipeline.php`:

```php
$app->pipe(\Dot\Session\SessionMiddleware::class);
```

The middleware starts the session on each request that goes through it. If the session was inactive for more than `rememberMeInactive` seconds, the middleware destroys the session, expires the session cookie and starts a new, empty session. Then it writes the current time to the `LAST_ACTIVITY` key of the session storage.

> Because the middleware starts the session, a session cookie can be sent on each request that goes through it. If some routes must not use a session, pipe the middleware only on the routes that need it.

## Configure dot-session

Add the `dot_session` key to your configuration, for example in `config/autoload/session.global.php`:

```php
return [
    'dot_session' => [
        // Seconds of inactivity after which the session is destroyed. The default is 1800.
        'rememberMeInactive' => 1800,
    ],
];
```

## Configure laminas-session

dot-session gives these defaults:

```php
return [
    'session_manager'    => [
        'validators' => [
            'classes' => [],
            'options' => [],
        ],
        'options'    => [],
    ],
    'session_storage'    => [
        'type' => \Laminas\Session\Storage\SessionArrayStorage::class,
    ],
    'session_containers' => [],
];
```

laminas-session 3 reads the session validators from `session_manager.validators.classes`. A flat list, as in laminas-session 2, causes a `TypeError`.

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

The `Laminas\Session\Validator\Id` validator is attached by default.

For the `session_config` keys, see the [laminas-session documentation](https://docs.laminas.dev/laminas-session/config/).
