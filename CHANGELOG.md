# Changelog

## [Unreleased](https://codefloe.com/celema/session/compare/0.4.0...HEAD)

No notable changes since the last release.

## [0.4.0](https://codefloe.com/celema/session/src/tag/0.4.0) (2026-10-13)

### Breaking

- `Session::start()` now throws when `use_strict_mode` is enabled and a custom session handler does not implement `SessionUpdateTimestampHandlerInterface`. PHP silently skips strict session ID validation for such handlers. Implement the interface or set `use_strict_mode` to `false`.
- `Session::regenerate()` now also removes all CSRF tokens of `$session->csrf`, so a token issued before a login no longer verifies afterwards. Render forms again after calling it.

### Added

- `Csrf::clear()` to remove the tokens of all pages.

### Fixed

- Remembered URIs whose path contains a colon followed by digits, such as `/albums:42`, are no longer rejected as unsafe.

## [0.3.0](https://codefloe.com/celema/session/src/tag/0.3.0) (2026-07-18)

### Changed

- Renamed the Composer package to `celema/session` and moved PHP classes from `Celemas\Session` to `Celema\Session`.
- Renamed the default session helper storage keys to `celema_csrf_tokens`, `celema_flash_messages`, and `celema_remembered_uri`.

### Removed

- Removed the previous Composer package name and PHP namespace; consumers must update their dependency and imports.

## [0.2.0](https://codefloe.com/celema/session/src/tag/0.2.0) (2026-05-10)

### Breaking

- Renamed the package metadata, root namespace, repository URLs, homepage, and contact email to Celemas.
- Session cookies now default to `Secure`; set `cookie_secure` to `false` only for intentional plain HTTP environments.
- `Session` constructor arguments are now ordered as `$options`, `$name`, `$handler`, `$helpers`.
- CSRF now uses `celemas_csrf_tokens`, `_token`, and `X-CSRF-Token` as default storage key, form field, and header names.
- Flash and remembered URI helpers now use `celemas_flash_messages` and `celemas_remembered_uri` as default storage keys.
- Remembered URIs now use `$session->uri->remember()` and `$session->uri->pull()` instead of direct `Session` methods.
- CSRF tokens now use `$session->csrf->token()` or `new Csrf($session)` instead of `new Csrf()` and `Csrf::get()`.
- Flash messages now use `$session->flash->add()`, `$session->flash->pop()`, and `$session->flash->has()` instead of direct `Session` methods.
- `Session::forget()` has been replaced with `Session::destroy()`, which now requires an active session and throws when destruction fails.
- Session key removal now uses `Session::remove()` instead of `Session::unset()`.
- Remembered URI redirects now only return safe local paths.
- Session ID regeneration now throws when the session is inactive or regeneration fails.
- Session data helpers now throw when used without an active session.
- Custom session handler registration now throws when setup fails.
- Sessions now use PHP's `nocache` cache limiter by default. Set `cache_limiter` to `''` to disable PHP cache headers.
- CSRF helpers now throw when used without an active session.
- Flash messages are now stored and returned as raw strings. Escape them at render time.

### Added

- `Contract\Helpers` and `Helpers` for customizing session helper instances.
- `Session::$uri` for remembered URI access.
- `Csrf::refresh()` and `Csrf::remove()` helpers.
- `Session::$csrf` for CSRF token access.
- `Flash::peek()` and `Flash::clear()` helpers.
- `Session::$flash` for flash message access.
- `Session::close()` to write the current session data and close the active session.
- session data helpers for reading all data, clearing the session, removing keys, and pulling values.
- secure default options for native PHP sessions.

### Fixed

- Fixed CSRF verification creating missing tokens as a side effect.
- Preserved SameSite and partitioned metadata when deleting session cookies.

## [0.1.0](https://codefloe.com/celema/session/src/tag/0.1.0) (2026-01-31)

Initial release.

### Added

- Session management library for PHP applications
- Secure session ID generation and handling
- Session storage abstraction
