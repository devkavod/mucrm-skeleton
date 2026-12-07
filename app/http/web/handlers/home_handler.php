<?php

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;

class home_handler extends handler
{
    /**
     * Página inicial: renderiza themes/{tema}/php/home.mucrm.php dentro de _layouts/app.
     *
     * @return mixed
     */
    public function index()
    {
        return $this->view('home')->title('Bem-vindo ao MUCRM');
    }
}
