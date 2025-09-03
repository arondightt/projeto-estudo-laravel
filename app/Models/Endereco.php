<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\EnderecoLog;

class Endereco extends Model
{
    protected $table = 'enderecos';
    protected $fillable = [
        'client_id',
        'situacao',
        'cep',
        'rua',
        'numero',
        'bairro',
        'cidade',
        'estado',
        'endereco_principal',
    ];

        public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

       protected static function booted()
    {
        static::created(function ($endereco) {
            foreach ($endereco->getAttributes() as $campo => $valor) {
                if (in_array($campo, ['created_at', 'updated_at'])) {
                    continue;
                }
                // auth()->user()->name

                EnderecoLog::create([
                    'endereco_id'        => $endereco->id,
                    'alterado_por'     => 0 ?? 'sistema',
                    'campo_alterado'   => $campo,
                    'dados_anteriores' => '',      
                    'dados_novos'      => $valor,    
                    'data_alteracao'   => $endereco->created_at->format('Y-m-d'),
                    'hora_alteracao'   => $endereco->created_at->format('H:i:s'),
                ]);
            }
        });

        static::updated(function ($endereco) {
            foreach ($endereco->getChanges() as $campo => $novoValor) {
                if ($campo === 'updated_at') {
                    continue;
                }

                EnderecoLog::create([
                    'endereco_id'        => $endereco->id,
                    'alterado_por'     => 0 ?? 'sistema',
                    'campo_alterado'   => $campo,
                    'dados_anteriores' => $endereco->getOriginal($campo),
                    'dados_novos'      => $novoValor,
                    'data_alteracao'   => $endereco->updated_at->format('Y-m-d'),
                    'hora_alteracao'   => $endereco->updated_at->format('H:i:s'),
                ]);
            }
        });
    }
}
