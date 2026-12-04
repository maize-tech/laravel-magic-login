<?php

namespace Maize\MagicLogin\Models;

use DateTime;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Maize\MagicLogin\Support\Config;

/**
 * @property string $uuid
 * @property int $authenticatable_id
 * @property string $authenticatable_type
 * @property int $logins
 * @property int|null $logins_limit
 * @property string $guard
 * @property string $redirect_url
 * @property DateTime $expires_at
 * @property array $metadata
 */
class MagicLogin extends Model
{
    use HasFactory;
    use HasUuids;
    use Prunable;

    /** @var string */
    protected $primaryKey = 'uuid';

    /** @var list<string> */
    protected $fillable = [
        'authenticatable_id',
        'authenticatable_type',
        'logins',
        'logins_limit',
        'guard',
        'redirect_url',
        'expires_at',
        'metadata',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'expires_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function authenticatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function prunable(): Builder
    {
        return static::where('expires_at', '<=', now());
    }

    public function login(): self
    {
        if (! $this->isAuthenticable()) {
            throw new Exception;
        }

        $this->loadMissing('authenticatable');

        if (! $this->claimLogin()) {
            throw new Exception;
        }

        auth()->guard($this->guard)->login(
            $this->authenticatable
        );

        return $this;
    }

    /**
     * Whether the link can still be used to login, without consuming it.
     */
    public function canLogin(): bool
    {
        return $this->isAuthenticable();
    }

    /**
     * The account identifier shown in the confirmation page.
     * Override this method to customize it: the value is always escaped by
     * the view and should let users recognize their own account.
     */
    public function getConfirmationIdentifier(): string
    {
        $this->loadMissing('authenticatable');

        $identifier = $this->authenticatable?->getAttribute(
            Config::getConfirmationIdentifier()
        );

        if (is_scalar($identifier) && filled($identifier)) {
            return (string) $identifier;
        }

        return (string) $this->authenticatable?->getKey();
    }

    /**
     * Atomically consume one use of the link. The limit is enforced by the
     * database in a single conditional UPDATE, so concurrent requests can
     * never claim more than `logins_limit` uses in total.
     *
     * Mirrors Model::increment() (same save query and model events), adding
     * the limit condition and checking the affected rows. The in-memory
     * `logins` value may lag behind the database under concurrency.
     */
    protected function claimLogin(): bool
    {
        $logins = $this->logins;

        $this->setAttribute('logins', $logins + 1);

        if ($this->fireModelEvent('updating') === false) {
            $this->setAttribute('logins', $logins);

            return false;
        }

        $claimed = $this->setKeysForSaveQuery($this->newQueryWithoutScopes())
            ->where(fn (Builder $query) => $query
                ->where('logins_limit', -1)
                ->orWhereColumn('logins', '<', 'logins_limit')
            )
            ->increment('logins');

        if ($claimed !== 1) {
            $this->setAttribute('logins', $logins);

            return false;
        }

        $this->syncChanges();
        $this->fireModelEvent('updated', false);
        $this->syncOriginalAttribute('logins');

        return true;
    }

    protected function isAuthenticable(): bool
    {
        $this->loadMissing('authenticatable');

        if (is_null($this->authenticatable)) {
            return false;
        }

        if ($this->logins_limit === -1) {
            return true;
        }

        if ($this->logins_limit > $this->logins) {
            return true;
        }

        return false;
    }
}
