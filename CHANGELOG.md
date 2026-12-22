# Changelog

## 6.0.0 - 2026-12-22

### Changed

- Require `laminas/laminas-session` `^3.0.0` and `laminas/laminas-stdlib` `^3.22.0`.
- `SessionMiddleware` accepts `Laminas\Session\ManagerInterface` instead of `Laminas\Session\SessionManager`. The protected property `$defaultSessionManager` is now `$sessionManager`.
- `ConfigProvider` includes the dependency config of `Laminas\Session\ConfigProvider`.
- `SessionMiddleware` starts the session before it reads the storage.
- The factories throw `Dot\Session\Exception\RuntimeException`.
- `SessionOptions` extends `AbstractOptions<int>` and declares no template.
- PHPStan runs at level 8.
- PHPUnit fails on deprecations, notices, warnings and risky tests.

### Added

- Declare `psr/container` and `psr/http-server-handler` as requirements.
- The constant `SessionMiddleware::LAST_ACTIVITY`.
- Documentation for version 6 and an upgrade guide from 5.x.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- `SessionMiddleware` writes `LAST_ACTIVITY` again, so the `rememberMeInactive` timeout works. The write was removed in 5.4.0.
- The default `session_manager.validators` config uses the shape that laminas-session 3 reads.
- The PHPStan workflow file parses again.
- The PHPUnit schema location in `phpunit.xml`.
- A parse error in the factory example of the documentation.

## 5.9.0 - 2026-12-08

### Changed

- Support PHP 8.3, 8.4, 8.5 and 8.6. Remove PHP 8.2.
- Require `phpunit/phpunit` `^12.5.22`.
- Update the GitHub Actions versions.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.8.0 - 2025-11-17

### Changed

- Support PHP 8.2, 8.3, 8.4 and 8.5. Remove PHP 8.1.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.7.0 - 2025-03-08

### Changed

- Replace Psalm with PHPStan.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.6.0 - 2024-08-08

### Changed

- Support PHP 8.3. Require `laminas/laminas-session` `^2.21.0` and `laminas/laminas-stdlib` `^3.18.0`.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.5.1 - 2024-07-03

### Changed

- README: add the note that the package is a wrapper of laminas-session.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.5.0 - 2024-05-03

### Changed

- Nothing

### Added

- Documentation.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.4.2 - 2023-11-30

### Changed

- Nothing

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Add a missing annotation.

## 5.4.1 - 2023-08-22

### Changed

- Nothing

### Added

- Codecov workflow and badge.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.4.0 - 2023-07-28

### Changed

- Nothing

### Added

- Tests, Psalm and the Laminas coding standard.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.3.0 - 2023-03-29

### Changed

- Nothing

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- `laminas/laminas-dependency-plugin`.

### Fixed

- Nothing

## 5.2.0 - 2023-02-08

### Changed

- Support PHP 8.1 and 8.2.
- The middleware reads and writes `LAST_ACTIVITY` through the session storage.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- The remember-me functionality.

### Fixed

- Nothing

## 5.1.0 - 2020-11-03

### Changed

- Composer 2 compatibility.
- Update composer.json to require version 2 of laminas/laminas-dependency-plugin to be Composer 2 compatible.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- bump min version of laminas/laminas-dependency-plugin
- bump min version of laminas/laminas-session

## 5.0.2 - 2020-09-09

### Changed

- composer.json

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- extra dev branches

### Fixed

- Nothing

## 5.0.1 - 2020-09-09

### Changed

- CHANGELOG.md

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 5.0 - 2020-09-09

### Changed

- SessionMiddleware.php
- SessionMiddlewareFactory.php
- ConfigProvider.php

### Added

- AutoLoginMiddleware.php
- AutoLoginMiddlewareFactory.php

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 4.1.0 - 2020-04-27

### Changed

- Packages Updates

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 4.0.0 - 2020-01-30

### Changed

- Laminas and Mezzio migration.

### Added

- Added Laminas dependencies

### Deprecated

- Nothing

### Removed

- Removed Zend packages dependencies

### Fixed

- Nothing

## 1.3.0 - 2018-05-04

Migrate package to ZE3

### Changed

- SessionMiddleware implements PSR15 middleware from package `psr/http-server-middleware`
- Delegates are replaced with request handlers

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 1.2.0 - 2017-03-15

Migrate package to ZE2

### Changed

- Updated factories to use PSR11 container
- SessionMiddleware implements PSR15 middleware

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 1.0.1 - 2017-03-11

Updated php file headers doc blocks

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 1.0.0 - 2017-03-08

Initial tagged release

### Added

- Everything

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing
