<?php

/**
 * Rotas de API (prefixo /api, sem CSRF). Para exigir token, use o middleware
 * 'auth:api'; a origem é conferida por 'api.allow' (config/auth.php → allowed).
 */

use MUCRM\engine\support\facades\uri;

uri::group(['prefix' => 'api', 'without_csrf' => true], function () {
    // uri::get('/status', fn () => ['status' => 'ok']);
});
