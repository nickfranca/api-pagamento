<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PixPagamento extends Model
{
    protected $fillable = [
        'chave', 'valor', 'descricao', 'status',
        'end_to_end_id', 'dados_destinatario',
        'dados_retorno', 'confirmado_em', 'erro_detail',
    ];

    protected $casts = [
        'confirmado_em' => 'datetime',
    ];
}
