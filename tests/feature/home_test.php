<?php

namespace MUCRM\tests\feature;

use MUCRM\engine\testing\test_case;

/**
 * A página inicial abre. Chama a rota pelo kernel, sem servidor (testing\test_case).
 *
 * Testes com banco: use MUCRM\engine\testing\refresh_database; dentro da classe. O banco
 * é o do .env.testing e cada teste roda numa transação desfeita no fim.
 */
class home_test extends test_case
{
    public function test_home_page_opens(): void
    {
        $this->get('/')
            ->assert_ok()
            ->assert_see('Sua aplicação MUCRM está funcionando.');
    }
}
