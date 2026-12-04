<?php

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
