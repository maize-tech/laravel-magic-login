<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('Confirm sign in') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f3f4f6; color: #111827; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
        main { width: 100%; max-width: 26rem; margin: 1rem; padding: 2rem; background: #fff; border-radius: .5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, .12); text-align: center; }
        h1 { margin: 0 0 1rem; font-size: 1.25rem; }
        p { margin: 0 0 1rem; line-height: 1.5; }
        .identifier { font-weight: 600; overflow-wrap: anywhere; }
        .hint { color: #6b7280; font-size: .875rem; }
        button { width: 100%; padding: .75rem 1rem; border: 0; border-radius: .375rem; background: #111827; color: #fff; font: inherit; font-weight: 600; overflow-wrap: anywhere; cursor: pointer; }
    </style>
</head>
<body>
    <main>
        <h1>{{ __('Confirm sign in') }}</h1>

        <p>
            {{ __('You are about to sign in to the following account:') }}<br>
            <span class="identifier">{{ $identifier }}</span>
        </p>

        <p class="hint">{{ __('If this is not your account, or you did not request this link, close this page.') }}</p>

        <form method="POST" action="{{ $action }}">
            @csrf

            <button type="submit">{{ __('Sign in as :identifier', ['identifier' => $identifier]) }}</button>
        </form>
    </main>
</body>
</html>
