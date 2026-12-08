<?php

namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\middleware;
use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\url_manager;

/**
 * Só deixa passar quem fez login (guard 'user').
 *
 * Uso: uri::group(['middleware' => ['auth:user']], ...) ou ->middleware('auth:user')
 */
class user_auth extends middleware
{
    protected string $alias = 'auth:user';

    public function handle(): bool
    {
        if (!auth::check('user')) {
            // Com a tela de login (php mucrm make:auth), vai para ela; sem, para a home.
            res()->to(url_manager::has_route('login') ? 'login' : '/');

            return false;
        }

        return true;
    }
}
