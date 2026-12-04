<?php

use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Maize\MagicLogin\Facades\MagicLink;
use Maize\MagicLogin\Models\MagicLogin;
use Maize\MagicLogin\Notifications\MagicLinkNotification;
use Maize\MagicLogin\Support\AuthData;
use Maize\MagicLogin\Tests\Support\Exceptions\InvalidSignatureTestException;
use Maize\MagicLogin\Tests\Support\Models\Admin;
use Maize\MagicLogin\Tests\Support\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\followingRedirects;
use function Pest\Laravel\get;
use function Pest\Laravel\getJson;
use function Pest\Laravel\post;
use function Pest\Laravel\postJson;
use function Spatie\PestPluginTestTime\testTime;

it('can generate valid uri', function (Authenticatable&Model $user, $generator, $redirectUrl, $guard, $expiration) {
    testTime()->freeze();

    Notification::fake();

    $uri = $generator($user);

    $query = parse_url($uri, PHP_URL_QUERY);
    parse_str($query, $query);

    $data = AuthData::fromString($query['data'])->toArray();

    expect((int) $query['expires'])->toBe(
        now()->addMinutes($expiration)->timestamp
    );

    $model = MagicLogin::first();

    expect($model)
        ->uuid->toBe($data['uuid'])
        ->authenticatable_id->toBe($user->getKey())
        ->authenticatable_type->toBe($user->getMorphClass())
        ->guard->toBe($guard)
        ->redirect_url->toBe($redirectUrl);

    expect($model->expires_at->timestamp)
        ->toBe(now()->addMinutes($expiration)->timestamp);

    Notification::assertNothingSent();
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home'
        ),
        '/home',
        'web',
        120,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/dashboard',
            expiration: now()->addMinutes(2000)
        ),
        '/dashboard',
        'web',
        2000,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
            guard: 'admin'
        ),
        '/home',
        'admin',
        120,
    ],
    [
        fn () => Admin::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home'
        ),
        '/home',
        'web',
        120,
    ],
]);

it('can generate valid uri with immutable dates', function ($expiration, int $minutes) {
    Date::use(CarbonImmutable::class);

    testTime()->freeze();

    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        expiration: value($expiration),
    );

    $query = parse_url($uri, PHP_URL_QUERY);
    parse_str($query, $query);

    expect((int) $query['expires'])->toBe(
        now()->addMinutes($minutes)->timestamp
    );

    expect(MagicLogin::first()->expires_at->timestamp)
        ->toBe(now()->addMinutes($minutes)->timestamp);

    Date::useDefault();
})->with([
    [null, 120],
    [30, 30],
    [fn () => now()->addMinutes(2000), 2000],
]);

it('can send valid uri', function (Authenticatable&Model $user, $generator, $redirectUrl, $guard, $expiration) {
    testTime()->freeze();

    Notification::fake();

    $uri = $generator($user);

    $query = parse_url($uri, PHP_URL_QUERY);
    parse_str($query, $query);

    $data = AuthData::fromString($query['data'])->toArray();

    expect((int) $query['expires'])->toBe(
        now()->addMinutes($expiration)->timestamp
    );

    $model = MagicLogin::first();

    expect($model)
        ->uuid->toBe($data['uuid'])
        ->authenticatable_id->toBe($user->getKey())
        ->authenticatable_type->toBe($user->getMorphClass())
        ->guard->toBe($guard)
        ->redirect_url->toBe($redirectUrl);

    expect($model->expires_at->timestamp)
        ->toBe(now()->addMinutes($expiration)->timestamp);

    Notification::assertSentTo(
        [$user], MagicLinkNotification::class
    );
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::send(
            authenticatable: $user,
            redirectUrl: '/home'
        ),
        '/home',
        'web',
        120,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::send(
            authenticatable: $user,
            redirectUrl: '/dashboard',
            expiration: now()->addMinutes(2000)
        ),
        '/dashboard',
        'web',
        2000,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::send(
            authenticatable: $user,
            redirectUrl: '/home',
            guard: 'admin'
        ),
        '/home',
        'admin',
        120,
    ],
    [
        fn () => Admin::factory()->create(),
        fn ($user) => MagicLink::send(
            authenticatable: $user,
            redirectUrl: '/home'
        ),
        '/home',
        'web',
        120,
    ],
]);

it('can authenticate user', function (Authenticatable&Model $user, $generator, $text, $status) {
    $uri = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus($status)
        ->assertSeeText($text);

    assertAuthenticatedAs($user);

    auth()->logout();

    assertGuest();
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
        ),
        'home',
        200,
    ],
    [
        fn () => Admin::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/dashboard',
        ),
        'dashboard',
        200,
    ],
]);

it('can invalidate the old uri and regenerate a new one', function (Authenticatable&Model $user, $generator, $text, $status) {
    $uri1 = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri1)
        ->assertStatus($status)
        ->assertSeeText($text);

    auth()->logout();

    $uri2 = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri2)
        ->assertStatus($status)
        ->assertSeeText($text);

    auth()->logout();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri1)
        ->assertStatus(403);

    auth()->logout();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri2)
        ->assertStatus($status)
        ->assertSeeText($text);
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
            loginsLimit: -1, // links are reused to tell revocation apart from consumption
        ),
        'home',
        200,
    ],
]);

it('can force single uri for single user', function (Authenticatable&Model $user, $generator, $text, $status) {
    config()->set('magic-login.force_single', false);

    $uri1 = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri1)
        ->assertStatus($status)
        ->assertSeeText($text);

    auth()->logout();

    $uri2 = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri2)
        ->assertStatus($status)
        ->assertSeeText($text);

    auth()->logout();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri1)
        ->assertStatus($status);

    auth()->logout();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri2)
        ->assertStatus($status)
        ->assertSeeText($text);
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
            loginsLimit: -1, // links are reused to check they are not revoked
        ),
        'home',
        200,
    ],
]);

it('can fail with invalid signature', function (Authenticatable&Model $user, $generator, $text, $status) {
    testTime()->freeze();

    $uri = $generator($user);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus($status)
        ->assertSeeText($text);

    assertGuest();
})->with([
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
            expiration: now()->subMinutes(2000)
        ),
        'Invalid signature.',
        403,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => MagicLink::make(
            authenticatable: $user,
            redirectUrl: '/home',
        ).'tampered',
        'Invalid signature.',
        403,
    ],
    [
        fn () => User::factory()->create(),
        fn ($user) => '/magic-login',
        'Invalid signature.',
        403,
    ],
]);

it('can not authenticate a non-existent user', function () {
    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home'
    );

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(200)
        ->assertSeeText('home');

    auth()->logout();

    $user->delete();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');
});

it('can change invalid signature http status code', function () {
    config()->set('magic-login.exception', InvalidSignatureTestException::class);

    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home'
    );

    $user->delete();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(418)
        ->assertSeeText('Invalid signature (418).');
});

it('issues single-use links with the default configuration', function () {
    expect(config('magic-login.logins_limit'))->toBeNull();

    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    expect(MagicLogin::first()->logins_limit)->toBe(1);

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(200)
        ->assertSeeText('home');

    auth()->logout();

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(1);
});

it('does not log out the current user when the link is no longer usable', function (Closure $generator) {
    $owner = User::factory()->create();
    $current = User::factory()->create();

    $uri = $generator($owner);

    actingAs($current);

    followingRedirects()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');

    assertAuthenticatedAs($current);
})->with([
    'consumed link' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
                loginsLimit: 1,
            );

            followingRedirects()
                ->assertGuest()
                ->getJson($uri)
                ->assertStatus(200)
                ->assertSeeText('home');

            auth()->logout();

            expect(MagicLogin::first()->logins)->toBe(1);

            return $uri;
        },
    ],
    'link revoked by force single' => [
        function (User $owner) {
            config()->set('magic-login.force_single', true);

            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            expect(MagicLogin::count())->toBe(1);

            return $uri;
        },
    ],
    'link with deleted record' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            MagicLogin::query()->delete();

            expect(MagicLogin::count())->toBe(0);

            return $uri;
        },
    ],
]);

it('keeps the configured exception without logging out the current user', function () {
    config()->set('magic-login.exception', InvalidSignatureTestException::class);

    $owner = User::factory()->create();
    $current = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $owner,
        redirectUrl: '/home',
    );

    MagicLogin::query()->delete();

    actingAs($current);

    followingRedirects()
        ->getJson($uri)
        ->assertStatus(418)
        ->assertSeeText('Invalid signature (418).');

    assertAuthenticatedAs($current);
});

it('allows unlimited logins only when explicitly configured', function () {
    config()->set('magic-login.logins_limit', -1);

    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    expect(MagicLogin::first()->logins_limit)->toBe(-1);

    for ($i = 0; $i < 3; $i++) {
        followingRedirects()
            ->assertGuest()
            ->getJson($uri)
            ->assertStatus(200)
            ->assertSeeText('home');

        auth()->logout();
    }
});

it('can work with logins limit', function ($limit) {
    config()->set('magic-login.logins_limit', $limit);

    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    for ($i = 0; $i < $limit; $i++) {
        followingRedirects()
            ->assertGuest()
            ->getJson($uri)
            ->assertStatus(200)
            ->assertSeeText('home');

        auth()->logout();
    }

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');
})->with([1, 2, 3, 4, 5, 10, 20]);

it('cannot exceed logins limit with stale concurrent reads', function ($limit) {
    Event::fake([Login::class]);

    $user = User::factory()->create();

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        loginsLimit: $limit,
    );

    // every "request" reads the row before any other one consumes a use
    $stale = Collection::times($limit + 3, fn () => MagicLogin::first());

    $succeeded = $stale->filter(function (MagicLogin $model) {
        try {
            $model->login();

            return true;
        } catch (Exception) {
            return false;
        }
    });

    expect($succeeded)->toHaveCount($limit);
    expect(MagicLogin::first()->logins)->toBe($limit);
    Event::assertDispatchedTimes(Login::class, $limit);
})->with([1, 2, 5]);

it('rejects a request that loses the race for the last login', function () {
    $user = User::factory()->create();

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        loginsLimit: 1,
    );

    // the request holds a stale copy while another one consumes the last use
    MagicLogin::retrieved(fn () => MagicLogin::query()->toBase()->update(['logins' => 1]));

    followingRedirects()
        ->assertGuest()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(1);
});

it('fires model events when a login is claimed', function () {
    $user = User::factory()->create();

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        loginsLimit: 1,
    );

    $events = [];
    MagicLogin::updating(function () use (&$events) {
        $events[] = 'updating';
    });
    MagicLogin::updated(function () use (&$events) {
        $events[] = 'updated';
    });

    $model = MagicLogin::first()->login();

    expect($events)->toBe(['updating', 'updated']);

    expect($model)
        ->logins->toBe(1)
        ->wasChanged('logins')->toBeTrue();
});

it('can login indefinitely with unlimited logins', function () {
    $user = User::factory()->create();

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        loginsLimit: -1,
    );

    Collection::times(5, fn () => MagicLogin::first())
        ->each(fn (MagicLogin $model) => $model->login());

    expect(MagicLogin::first()->logins)->toBe(5);
});

it('can revoke all uri for single user', function ($force, $count) {
    config()->set('magic-login.force_single', $force);

    $user = User::factory()->create();

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    expect(MagicLogin::count())->toBe($count);

    MagicLink::revokeAll($user);

    expect(MagicLogin::count())->toBe(0);
})->with([
    [true, 1],
    [false, 2],
]);

it('can store metadata', function ($metadata, $count) {
    $user = User::factory()->create();

    MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        metadata: $metadata,
    );

    expect(
        MagicLogin::query()->where('metadata->test', true)->count()
    )->toBe($count);
})->with([
    [['test' => true], 1],
    [['test' => false], 0],
]);

it('can fail with guest user', function ($route) {
    assertGuest()
        ->getJson($route)
        ->assertStatus(401);
})->with([
    'home',
    'dashboard',
]);

/**
 * Enable the confirmation page and register the routes like an application
 * would do in routes/web.php (session + CSRF middlewares).
 */
function enableConfirmation(): void
{
    config()->set('magic-login.confirmation.enabled', true);

    Route::middleware('web')->group(fn () => MagicLink::route());
    Route::getRoutes()->refreshNameLookups();

    // Laravel skips the CSRF check while running unit tests: leave the
    // testing environment so the real protection is exercised.
    app()->instance('env', 'production');
}

function userWithEmail(string $email): User
{
    $user = User::factory()->create();
    $user->forceFill(['email' => $email])->save();

    return $user;
}

function freshCsrfToken(): string
{
    session()->regenerateToken();

    return session()->token();
}

/** The signed url the confirmation form posts to, read from the page. */
function confirmationFormAction(string $html): string
{
    expect(preg_match('/<form method="POST" action="([^"]+)">/', $html, $matches))->toBe(1);

    return html_entity_decode($matches[1], ENT_QUOTES);
}

it('shows the confirmation page without authenticating on GET', function () {
    enableConfirmation();

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    $response = get($uri)
        ->assertOk()
        ->assertViewIs('magic-login::confirm')
        ->assertSeeText('Sign in as owner@example.com')
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('X-Frame-Options', 'DENY');

    expect($response->headers->get('Cache-Control'))->toContain('no-store');

    // the form posts back to the full signed url, with a CSRF token
    $action = confirmationFormAction($response->getContent());

    parse_str(parse_url($uri, PHP_URL_QUERY), $expected);
    parse_str(parse_url($action, PHP_URL_QUERY), $actual);

    expect($actual)->toBe($expected);
    expect(parse_url($action, PHP_URL_PATH))->toBe('/magic-login');

    $response->assertSee('name="_token" value="'.session()->token().'"', false);

    // the page must not load anything from elsewhere, its url is a credential
    expect($response->getContent())
        ->not->toMatch('/\b(src|href)\s*=/i')
        ->not->toMatch('/url\(|@import/i');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(0);
});

it('authenticates on POST with a valid signature and CSRF token', function () {
    enableConfirmation();

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    $action = confirmationFormAction(get($uri)->assertOk()->getContent());

    assertGuest();

    post($action, ['_token' => session()->token()])
        ->assertRedirect('/home');

    assertAuthenticatedAs($user);
    expect(MagicLogin::first()->logins)->toBe(1);

    // the link is single-use: neither the page nor the login work anymore
    auth()->logout();

    getJson($uri)->assertStatus(403);
    postJson($uri, ['_token' => freshCsrfToken()])->assertStatus(403);

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(1);
});

it('rejects a POST without CSRF token when confirmation is enabled', function (array $payload) {
    enableConfirmation();

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    get($uri)->assertOk();

    post($uri, $payload)->assertStatus(419);

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(0);
})->with([
    'missing token' => [[]],
    'wrong token' => [['_token' => 'not-the-session-token']],
]);

it('rejects a POST with an invalid signature when confirmation is enabled', function (Closure $tamper) {
    enableConfirmation();

    testTime()->freeze();

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
        expiration: 10,
    );

    get($uri)->assertOk();

    postJson($tamper($uri), ['_token' => session()->token()])
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(0);
})->with([
    'tampered signature' => [fn (string $uri) => $uri.'tampered'],
    'missing signature' => [fn (string $uri) => preg_replace('/&signature=[^&]+/', '', $uri)],
    'unsigned url' => [fn (string $uri) => '/magic-login'],
    'expired link' => [function (string $uri) {
        testTime()->addMinutes(11);

        return $uri;
    }],
]);

it('does not show the confirmation page for a link that is no longer usable', function (Closure $generator) {
    enableConfirmation();

    config()->set('magic-login.exception', InvalidSignatureTestException::class);

    testTime()->freeze();

    $uri = $generator(userWithEmail('owner@example.com'));

    assertGuest();

    getJson($uri)
        ->assertStatus(418)
        ->assertSeeText('Invalid signature (418).')
        ->assertDontSeeText('owner@example.com');

    postJson($uri, ['_token' => freshCsrfToken()])
        ->assertStatus(418)
        ->assertSeeText('Invalid signature (418).');

    assertGuest();
})->with([
    'consumed link' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
                loginsLimit: 1,
            );

            post($uri, ['_token' => freshCsrfToken()])->assertRedirect('/home');

            auth()->logout();

            expect(MagicLogin::first()->logins)->toBe(1);

            return $uri;
        },
    ],
    'revoked link' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            MagicLink::revokeAll($owner);

            return $uri;
        },
    ],
    'link revoked by force single' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            return $uri;
        },
    ],
    'expired link' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
                expiration: 10,
            );

            testTime()->addMinutes(11);

            return $uri;
        },
    ],
    'link of a deleted user' => [
        function (User $owner) {
            $uri = MagicLink::make(
                authenticatable: $owner,
                redirectUrl: '/home',
            );

            $owner->delete();

            return $uri;
        },
    ],
]);

it('shows the account of the link to an already authenticated user and keeps them logged in until they confirm', function () {
    enableConfirmation();

    $owner = userWithEmail('owner@example.com');
    $current = userWithEmail('current@example.com');

    $uri = MagicLink::make(
        authenticatable: $owner,
        redirectUrl: '/home',
    );

    actingAs($current);

    get($uri)
        ->assertOk()
        ->assertSeeText('Sign in as owner@example.com')
        ->assertDontSeeText('current@example.com');

    assertAuthenticatedAs($current);
    expect(MagicLogin::first()->logins)->toBe(0);

    // a POST without CSRF token does not switch account either
    post($uri)->assertStatus(419);

    assertAuthenticatedAs($current);
    expect(MagicLogin::first()->logins)->toBe(0);

    // only the explicit confirmation does
    post($uri, ['_token' => session()->token()])->assertRedirect('/home');

    assertAuthenticatedAs($owner);
    expect(MagicLogin::first()->logins)->toBe(1);
});

it('does not log out the current user on an unusable link when confirmation is enabled', function () {
    enableConfirmation();

    $owner = userWithEmail('owner@example.com');
    $current = userWithEmail('current@example.com');

    $uri = MagicLink::make(
        authenticatable: $owner,
        redirectUrl: '/home',
    );

    MagicLink::revokeAll($owner);

    actingAs($current);

    getJson($uri)->assertStatus(403);

    assertAuthenticatedAs($current);

    postJson($uri, ['_token' => freshCsrfToken()])->assertStatus(403);

    assertAuthenticatedAs($current);

    postJson($uri.'tampered', ['_token' => freshCsrfToken()])->assertStatus(403);

    assertAuthenticatedAs($current);
});

it('never authenticates on GET when confirmation is enabled, whatever the route methods', function () {
    config()->set('magic-login.route.methods', ['GET', 'POST']);

    enableConfirmation();

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    followingRedirects()
        ->get($uri)
        ->assertOk()
        ->assertViewIs('magic-login::confirm');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(0);
});

it('refuses to login on GET when the login controller is routed directly with confirmation enabled', function () {
    // the routes were registered before the option was turned on, so GET
    // still points to the login controller
    config()->set('magic-login.confirmation.enabled', true);

    $user = userWithEmail('owner@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    followingRedirects()
        ->getJson($uri)
        ->assertStatus(403)
        ->assertSeeText('Invalid signature.');

    assertGuest();
    expect(MagicLogin::first()->logins)->toBe(0);
});

it('escapes the identifier shown in the confirmation page', function () {
    enableConfirmation();

    $user = userWithEmail('<script>alert(1)</script>@example.com');

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    get($uri)
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;@example.com', false);
});

it('can customize the identifier shown in the confirmation page', function (Closure $setup, string $expected) {
    enableConfirmation();

    $user = userWithEmail('owner@example.com');

    $setup($user);

    $uri = MagicLink::make(
        authenticatable: $user,
        redirectUrl: '/home',
    );

    get($uri)
        ->assertOk()
        ->assertSeeText("Sign in as {$expected}");
})->with([
    'model key when the email is empty' => [
        fn (User $user) => $user->forceFill(['email' => null])->save(),
        '1',
    ],
    'configured attribute' => [
        fn (User $user) => config()->set('magic-login.confirmation.identifier', 'id'),
        '1',
    ],
    'overridden model method' => [
        fn (User $user) => config()->set('magic-login.model', CustomIdentifierMagicLogin::class),
        'Account #1',
    ],
]);

class CustomIdentifierMagicLogin extends MagicLogin
{
    protected $table = 'magic_logins';

    public function getConfirmationIdentifier(): string
    {
        return 'Account #'.$this->authenticatable->getKey();
    }
}
