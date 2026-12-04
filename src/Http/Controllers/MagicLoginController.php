<?php

namespace Maize\MagicLogin\Http\Controllers;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Maize\MagicLogin\Http\Requests\MagicLoginRequest;
use Maize\MagicLogin\Models\MagicLogin;
use Maize\MagicLogin\Support\Config;

class MagicLoginController
{
    public function __invoke(MagicLoginRequest $request): Redirector|RedirectResponse
    {
        try {
            /** @var MagicLogin */
            $model = Config::getModel()
                ->query()
                ->with('authenticatable')
                ->findOrFail($request->getUuid());

            $model->login();

            return redirect($model->redirect_url);
        } catch (Exception) {
            throw Config::getException();
        }
    }
}
