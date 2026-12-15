<?php

namespace MUCRM\http\web\handlers;

use MUCRM\engine\support\translator;
use MUCRM\http\handler;

/**
 * Troca o idioma do site (sessão) e volta para a página de origem.
 */
class locale_handler extends handler
{
    public function switch(string $locale): void
    {
        $return = intended_url(route('home'));

        if (!translator::is_valid_locale($locale) || !in_array($locale, translator::available_locales(), true)) {
            redirect($return);

            return;
        }

        $_SESSION['locale'] = $locale;
        translator::set_locale($locale);

        redirect($return);
    }
}
