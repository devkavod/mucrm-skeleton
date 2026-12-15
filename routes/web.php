<?php

/**
 * Rotas do site. Rotas de módulos ficam em app/modules/{modulo}/routes.php e são
 * carregadas automaticamente.
 */

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\handlers\{home_handler, locale_handler};

uri::get('/', [home_handler::class, 'index'])->name('home');

uri::get('/locale/{locale:string}', [locale_handler::class, 'switch'])->name('locale.switch');
