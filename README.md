<p align="center">
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="/art/socialcard-dark.png">
  <source media="(prefers-color-scheme: light)" srcset="/art/socialcard-light.png">
  <img src="/art/socialcard-light.png" alt="Social Card of Laravel Magic Login">
</picture>
</p>

# Laravel Magic Login

[![Latest Version on Packagist](https://img.shields.io/packagist/v/maize-tech/laravel-magic-login.svg?style=flat-square)](https://packagist.org/packages/maize-tech/laravel-magic-login)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/maize-tech/laravel-magic-login/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/maize-tech/laravel-magic-login/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/maize-tech/laravel-magic-login/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/maize-tech/laravel-magic-login/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/maize-tech/laravel-magic-login.svg?style=flat-square)](https://packagist.org/packages/maize-tech/laravel-magic-login)

Easily add passwordless authentication into your application.

## Installation

You can install the package via composer:

```bash
composer require maize-tech/laravel-magic-login
```

You can publish the config and migration files and run the migrations with:

```bash
php artisan magic-login:install
```

This is the contents of the published config file:

```php
return [

    /*
    |--------------------------------------------------------------------------
    | Magic Login model
    |--------------------------------------------------------------------------
    |
    | Here you may specify the fully qualified class name of the magic login
    | model.
    | By default, the value is Maize\MagicLogin\Models\MagicLogin::class
    |
    */

    'model' => null,

    /*
    |--------------------------------------------------------------------------
    | Expiration time
    |--------------------------------------------------------------------------
    |
    | Here you may specify the amount of minutes before the magic login link
    | expires.
    | By default, the value is 120 minutes (2 hours).
    |
    */

    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication guard
    |--------------------------------------------------------------------------
    |
    | Here you may specify the guard you want to use to authenticate the user.
    | The guard name must be defined in your application's auth.php config file.
    | By default, the value is 'web'.
    |
    */

    'guard' => null,

    /*
    |--------------------------------------------------------------------------
    | Default redirect url
    |--------------------------------------------------------------------------
    |
    | Here you may specify the redirect url used by default if none is specified
    | when creating the magic link.
    |
    */

    'redirect_url' => null,

    /*
    |--------------------------------------------------------------------------
    | Exception class
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default exception class used for all package
    | related exceptions.
    | Useful if you need to customize the http status code in case an exception
    | is thrown during the magic login process.
    | By default, the value is Illuminate\Routing\Exceptions\InvalidSignatureException::class
    |
    */

    'exception' => null,

    /*
    |--------------------------------------------------------------------------
    | Force single link
    |--------------------------------------------------------------------------
    |
    | Here you can specify whether a user can only have one valid magic link
    | at a time or not.
    | If true, when you generate a new magic link for a specific user all
    | previously generated links will be revoked.
    | By default, the value is true.
    |
    */

    'force_single' => null,

    /*
    |--------------------------------------------------------------------------
    | Logins limit
    |--------------------------------------------------------------------------
    |
    | Here you can specify the amount of logins a user can perform with the
    | same magic link.
    | Can be either any number greater than or equal to 1, or -1, which lets
    | the user login indefinitely until the link expires or is revoked.
    | Anyone who obtains a copy of a reusable link (e.g. from access logs,
    | browser history or a forwarded email) can login as its owner, so raise
    | the limit only if you really need to.
    | By default, the value is 1 (single-use links).
    |
    */

    'logins_limit' => null,

    /*
    |--------------------------------------------------------------------------
    | Send Notification Action
    |--------------------------------------------------------------------------
    |
    | Here you can specify the fully qualified class name of a custom action
    | used to send the magic login email notification.
    | By default, the value is Maize\MagicLogin\Actions\SendMagicLinkAction::class
    */

    'send_notification_action' => null,

    /*
    |--------------------------------------------------------------------------
    | Notification class
    |--------------------------------------------------------------------------
    |
    | Here you can specify the fully qualified class name of the magic link
    | email notification.
    | By default, the value is Maize\MagicLogin\Notifications\MagicLinkNotification::class
    */

    'notification' => null,

    'confirmation' => [

        /*
        |--------------------------------------------------------------------------
        | Confirmation page
        |--------------------------------------------------------------------------
        |
        | Here you may specify whether opening a magic link should show a
        | confirmation page instead of logging in the user right away.
        | When enabled, the GET request never authenticates nor consumes the
        | link: it shows the account the user is about to sign in to, and only
        | the POST request sent by the confirmation form performs the login.
        | This lets users check the account before signing in and keeps automated
        | link openers from consuming single-use links. The route must be
        | registered with the session and CSRF middlewares (e.g. in routes/web.php).
        | By default, the value is false.
        |
        */

        'enabled' => null,

        /*
        |--------------------------------------------------------------------------
        | Confirmation identifier
        |--------------------------------------------------------------------------
        |
        | Here you may specify the attribute of the authenticatable model shown
        | in the confirmation page to let users recognize the account.
        | When the attribute is empty, the model key is shown instead.
        | By default, the value is 'email'.
        |
        */

        'identifier' => null,

        /*
        |--------------------------------------------------------------------------
        | Confirmation view
        |--------------------------------------------------------------------------
        |
        | Here you may specify the view used to render the confirmation page.
        | By default, the value is 'magic-login::confirm'.
        |
        */

        'view' => null,

        /*
        |--------------------------------------------------------------------------
        | Confirmation controller
        |--------------------------------------------------------------------------
        |
        | Here you may specify the fully qualified class name of a custom controller
        | class used to show the confirmation page.
        | By default, the value is Maize\MagicLogin\Http\Controllers\MagicLoginConfirmationController::class.
        |
        */

        'controller' => null,

    ],

    'route' => [

        /*
        |--------------------------------------------------------------------------
        | Route method
        |--------------------------------------------------------------------------
        |
        | Here you may specify the route's allowed methods.
        | Ignored when the confirmation page is enabled: in that case GET
        | shows the confirmation page and POST performs the login.
        | By default, the value is 'GET'.
        |
        */

        'methods' => null,

        /*
        |--------------------------------------------------------------------------
        | Route URI
        |--------------------------------------------------------------------------
        |
        | Here you may specify the route's uri.
        | By default, the value is 'magic-login'.
        |
        */

        'uri' => null,

        /*
        |--------------------------------------------------------------------------
        | Route name
        |--------------------------------------------------------------------------
        |
        | Here you may specify the route's name.
        | By default, the value is 'magic-login'.
        |
        */

        'name' => null,

        /*
        |--------------------------------------------------------------------------
        | Route controller
        |--------------------------------------------------------------------------
        |
        | Here you may specify the fully qualified class name of a custom controller
        | class used to handle the magic login request.
        | By default, the value is Maize\MagicLogin\Http\Controllers\MagicLoginController::class.
        |
        */

        'controller' => null,

        /*
        |--------------------------------------------------------------------------
        | Route middlewares
        |--------------------------------------------------------------------------
        |
        | Here you may specify the list of middlewares used by the magic login route.
        | By default, the value is Maize\MagicLogin\Http\Middleware\ValidateSignature::class.
        |
        */

        'middleware' => null,

    ],

];
```

## Usage

### Basic

To use the package, all you have to do is include the magic link route in your routes file.
By default, you should include it under `routes/web.php`:

``` php
use Maize\MagicLogin\Facades\MagicLink;

MagicLink::route();
```

That's it!
Once done, you can already generate an invitation link to any model extending the `Authenticatable` class using the `make` method:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::make(
    authenticatable: $user
);
```

### Email notifications

#### Send an email notification

Optionally, you may also automatically send an email notification to the given user using the `send` method:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user
);
```

which is equals to using the `make` method with the `notify` parameter set to `true`:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::make(
    authenticatable: $user,
    notify: true
);
```

#### Customize the notification class

When needed, you can customize the email notification.
All you have to do is create your own notification and override the default `MagicLinkNotification` class:

``` php
use Illuminate\Notifications\Messages\MailMessage;
use Maize\MagicLogin\Notifications\MagicLinkNotification as BaseMagicLinkNotification;

class MagicLinkNotification extends BaseMagicLinkNotification
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->line(__('This is my custom magic link notification message'))
            ->action(__('Join now'), $this->uri);
    }
}
```

Finally, you can update the `notification` attribute under `config/magic-login.php` with the new class path.

### Force single link

When enabled, users can only have one valid link at a time.
This means that when a new link is created, all previously created links are invalidated.

To enable this option, you can set the `force_single` attribute under `config/magic-login.php` to `true`.

### Confirmation page

By default, opening a magic link logs the user in right away.
You can require an explicit confirmation step instead: the link opens a page showing which account the user is about to sign in to, and the login only happens once they confirm.

This way users always know which account they are entering, and automated link openers (mail gateways, link previewers) cannot consume single-use links before the user clicks them.

You can enable the confirmation page by setting the `confirmation.enabled` attribute under `config/magic-login.php` to `true`:

``` php
'confirmation' => [
    'enabled' => true,
],
```

When enabled:

- the `GET` request on the magic link **never** authenticates, never consumes a login and never changes who is logged in. After validating the signature and checking that the link is still usable, it shows a page stating which account the user is about to sign in to, with a "Sign in as ..." button;
- only the `POST` request sent by that button performs the login. It goes to the same signed url, so signature and expiration are verified again, and it must carry a valid CSRF token;
- the `route.methods` option is ignored: `MagicLink::route()` always registers `GET` for the confirmation page and `POST` (named `{route.name}.confirm`) for the login. The default login controller also refuses any non-`POST` request, so a link cannot log in through `GET` even if you register the routes yourself;
- an invalid, consumed or revoked link is rejected with the configured exception, and never logs out the current user.

> [!IMPORTANT]
> The confirmation page relies on Laravel's session and CSRF protection: `MagicLink::route()` **must** be registered in `routes/web.php` (or in any route group using the `web` middleware group). Do not register it in `routes/api.php` and do not add the route to the CSRF exceptions, otherwise the confirmation step cannot work as intended.

The option is read when the routes are registered: if you cache your routes, remember to run `php artisan route:cache` again after changing it.

#### Customize the identifier

The page shows a single piece of information about the account: by default its `email` attribute, falling back to the model key when the attribute is empty.

You can pick a different attribute with the `confirmation.identifier` option:

``` php
'confirmation' => [
    'enabled' => true,
    'identifier' => 'username',
],
```

For anything more complex, extend the `MagicLogin` model, override the `getConfirmationIdentifier` method and set the `model` attribute under `config/magic-login.php` to your class:

``` php
use Maize\MagicLogin\Models\MagicLogin as BaseMagicLogin;

class MagicLogin extends BaseMagicLogin
{
    protected $table = 'magic_logins';

    public function getConfirmationIdentifier(): string
    {
        return $this->authenticatable->full_name;
    }
}
```

Choose a value users can recognize as their own account, and nothing more: anyone holding the link can see it.

#### Customize the view

You can publish the confirmation view with:

```bash
php artisan vendor:publish --tag="magic-login-views"
```

The view is published to `resources/views/vendor/magic-login/confirm.blade.php` and receives two variables:

- `$identifier`: the account identifier. Always print it with Blade's escaped syntax (`{{ $identifier }}`), never with `{!! !!}`;
- `$action`: the signed url the form must `POST` to. Keep the `@csrf` directive in the form.

Alternatively, you can point the `confirmation.view` option to any view of your application.

The url of the page is itself the signed link, so the response is sent with the `Cache-Control: no-store`, `Referrer-Policy: no-referrer` and `X-Frame-Options: DENY` headers, and the default view does not load any external resource. If you customize the view, avoid external assets (fonts, scripts, analytics, images) for the same reason.

You can also replace the controller rendering the page with the `confirmation.controller` option; the `route.controller` and `route.middleware` options keep working as usual and apply to the `POST` request too.

### Magic link generator options

The package offers many useful parameters for the `make` method to allow you customizing every single magic link:

- [`Redirect url`](#redirect-url)
- [`Expiration time`](#expiration-time)
- [`Route name`](#route-name)
- [`Authentication guard`](#authentication-guard)
- [`Logins limit`](#logins-limit)
- [`Custom metadata`](#custom-metadata)

#### Redirect url

You can provide a redirect url used after authenticating the user:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    redirectUrl: 'yourapplication.test/your-path'
);
```

When not provided, the default value defined in `redirect_url` attribute under `config/magic-login.php` will be used.

#### Expiration time

You can define the amount of time before a magic link expires by providing a carbon instance or an integer with the amount of minutes:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    expiration: now()->addDays(10), // the link will expire in 10 days
);

$magicLink = MagicLink::send(
    authenticatable: $user,
    expiration: 60, // the link will expire in 1 hour (60 minutes)
);
```

When not provided, the default value defined in `expiration` attribute under `config/magic-login.php` will be used.

#### Route name

You can define the route name used to generate the magic link:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    routeName: 'magic-link',
);
```

When not provided, the default value defined in `route.name` attribute under `config/magic-login.php` will be used.

#### Authentication guard

You can define the authentication guard used to authenticate the user:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    guard: 'api' // the 'api' auth guard will be used
);
```

When not provided, the default value defined in `guard` attribute under `config/magic-login.php` will be used.

#### Logins limit

By default, magic links are single-use: once a link has been used to login, any further request with the same link is rejected.

You can define the amount of times a single link can be used before expiring.
The value can be either any number greater than or equal to 1, or -1, which lets the user login indefinitely:

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    loginsLimit: 5 // the link can be used 5 times at max
);

$magicLink = MagicLink::send(
    authenticatable: $user,
    loginsLimit: -1 // the link can be used an infinite amount of times
);
```

When not provided, the default value defined in `logins_limit` attribute under `config/magic-login.php` will be used (`1` when not set).

> [!WARNING]
> A link that can be used more than once stays a valid credential after the first login, until it expires or is revoked.
> Magic links are `GET` URLs and can end up in access logs, browser history, mail gateways or forwarded emails: anyone who obtains a copy of a reusable link can login as its owner.

#### Custom metadata

Optionally, you can store custom metadata in case you need to perform custom queries.

``` php
use App\Models\User;
use Maize\MagicLogin\Facades\MagicLink;
use Maize\MagicLogin\Models\MagicLogin;

$user = User::firstOrFail();

$magicLink = MagicLink::send(
    authenticatable: $user,
    metadata: ['test' => true]
);

MagicLogin::query()
    ->whereJsonContains('metadata->test', true)
    ->count(); // returns 1

MagicLogin::query()
    ->whereJsonContains('metadata->test', false)
    ->count(); // returns 0
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](https://github.com/maize-tech/.github/blob/main/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](https://github.com/maize-tech/.github/security/policy) on how to report security vulnerabilities.

## Credits

- [Enrico De Lazzari](https://github.com/enricodelazzari)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
