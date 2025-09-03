<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnderecoLog extends Model
{
        protected $table = 'endereco_logs';
    public $timestamps = false;
    
    protected $fillable = [
        'endereco_id',
        'alterado_por',
        'campo_alterado',
        'dados_anteriores',
        'dados_novos',
        'data_alteracao',
        'hora_alteracao',
    ];
}
