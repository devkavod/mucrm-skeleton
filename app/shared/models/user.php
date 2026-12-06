<?php

namespace MUCRM\shared\models;

use MUCRM\engine\auth\concerns\has_api_tokens;
use MUCRM\engine\database\schema;

/**
 * Usuário da aplicação (tabela users, criada pela migration 000001).
 */
class user extends schema
{
    use has_api_tokens;

    protected string $table = 'users';

    protected string $primaryKey = 'id';

    protected bool $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
