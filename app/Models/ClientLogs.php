<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientLogs extends Model
{
    protected $table = 'client_logs';
    public $timestamps = false;
    
    protected $fillable = [
        'client_id',
        'alterado_por',
        'campo_alterado',
        'dados_anteriores',
        'dados_novos',
        'data_alteracao',
        'hora_alteracao',
    ];

}
