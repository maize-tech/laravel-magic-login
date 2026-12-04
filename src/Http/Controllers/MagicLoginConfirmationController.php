<?php

namespace Maize\MagicLogin\Http\Controllers;

use Exception;
use Illuminate\Http\Response;
use Maize\MagicLogin\Http\Requests\MagicLoginRequest;
use Maize\MagicLogin\Models\MagicLogin;
use Maize\MagicLogin\Support\Config;

class MagicLoginConfirmationController
{
    /**
     * Show the confirmation page for a magic link, without authenticating
     * anyone, consuming a use of the link or touching the current session.
     */
    public function __invoke(MagicLoginRequest $request): Response
    {
        try {
            /** @var MagicLogin */
            $model = Config::getModel()
                ->query()
                ->with('authenticatable')
                ->findOrFail($request->getUuid());

            if (! $model->canLogin()) {
                throw new Exception;
            }

            $identifier = $model->getConfirmationIdentifier();
        } catch (Exception) {
            throw Config::getException();
        }

        // The page url contains the signed link: never cache it, never leak
        // it through the Referer header and never let it be framed.
        return response()
            ->view(Config::getConfirmationView(), [
                'identifier' => $identifier,
                'action' => $request->getRequestUri(),
            ])
            ->withHeaders([
                'Cache-Control' => 'no-store',
                'Referrer-Policy' => 'no-referrer',
                'X-Frame-Options' => 'DENY',
            ]);
    }
}
