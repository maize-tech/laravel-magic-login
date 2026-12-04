# Changelog

All notable changes to `laravel-magic-login` will be documented in this file.

## 2.7.2 - 2026-12-04

### What's Changed

* Document security considerations in the README by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/53

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.7.1...2.7.2

## 2.7.1 - 2026-12-04

### What's Changed

* Do not log out the current user on an invalid magic link by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/51

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.7.0...2.7.1

## 2.7.0 - 2026-12-04

### What's Changed

* Make magic links single-use by default by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/50

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.6.0...2.7.0

## 2.6.0 - 2026-12-04

### What's Changed

* Rename MagicLoginRequest::uuid() to getUuid() for Laravel 13 compatibility by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/49
* Harden logins limit handling on magic link login by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/48

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.5.0...2.6.0

## 2.4.0 - 2026-06-10

### What's Changed

* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot[bot] in https://github.com/maize-tech/laravel-magic-login/pull/33
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/maize-tech/laravel-magic-login/pull/34
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot[bot] in https://github.com/maize-tech/laravel-magic-login/pull/38
* Add Laravel 13 support by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/43

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.3.0...2.4.0

## 2.3.0 - 2025-06-24

### What's Changed

* support laravel 12 by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/30

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.2.1...2.3.0

## 2.2.1 - 2024-12-03

### What's Changed

* Update MagicLoginRequest.php by @nathanjansen in https://github.com/maize-tech/laravel-magic-login/pull/27

### New Contributors

* @nathanjansen made their first contribution in https://github.com/maize-tech/laravel-magic-login/pull/27

**Full Changelog**: https://github.com/maize-tech/laravel-magic-login/compare/2.2.0...2.2.1

## 2.2.0 - 2024-03-27

### What's Changed

* UPDATE php8.3 by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/14
* ADD Laravel 11 compatibility by @enricodelazzari in https://github.com/maize-tech/laravel-magic-login/pull/18

## 2.1.1 - 2023-07-17

- FIX missing string translation

## 2.1.0 - 2023-05-15

### What's Changed

- Updated ValidateSignature middleware
- Dropped support to Laravel 9

## 2.0.1 - 2023-02-28

### What's Changed

- Added metadata attribute to `MagicLink::send` method
- Added method documentation
- Fixed authenticatable attribute type

## 2.0.0 - 2023-02-27

### What's Changed

- Added metadata attribute to MagicLogin model

## 1.3.0 - 2023-02-14

### What's Changed

- Added new install command
- Added notification class customization
- Allow integer value for expiration in `MagicLink::make` method

## 1.2.0 - 2023-02-13

### What's Changed

- Add support to Laravel 10.x

## 1.1.0 - 2022-12-13

ADD magic link notification

## 1.0.0 - 2022-12-07

First release 🚀
