<?php

use MUCRM\engine\core\kernel;
use MUCRM\http\middlewares\set_locale;

require dirname(__DIR__) . '/vendor/autoload.php';

kernel::boot(dirname(__DIR__));
kernel::middleware([set_locale::class]);

return kernel::class;
