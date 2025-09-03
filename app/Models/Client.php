<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Endereco;
use App\Models\ClientLogs as ClientLog;

class Client extends Model
{
    protected $table = 'clients';
    protected $fillable = [
        'nome',
        'cpf',
        'email',
        'telefone',
        'data_nascimento',
        'genero',
        'situacao',
    ];

    public function enderecos()
    {
        return $this->hasMany(Endereco::class);
    }
    
    protected static function booted()
    {
        static::created(function ($client) {
            foreach ($client->getAttributes() as $campo => $valor) {
                if (in_array($campo, ['created_at', 'updated_at'])) {
                    continue;
                }
                // auth()->user()->name

                ClientLog::create([
                    'client_id'        => $client->id,
                    'alterado_por'     => 0 ?? 'sistema',
                    'campo_alterado'   => $campo,
                    'dados_anteriores' => '',      
                    'dados_novos'      => $valor,    
                    'data_alteracao'   => $client->created_at->format('Y-m-d'),
                    'hora_alteracao'   => $client->created_at->format('H:i:s'),
                ]);
            }
        });

        static::updated(function ($client) {
            foreach ($client->getChanges() as $campo => $novoValor) {
                if ($campo === 'updated_at') {
                    continue;
                }

                ClientLog::create([
                    'client_id'        => $client->id,
                    'alterado_por'     => 0 ?? 'sistema',
                    'campo_alterado'   => $campo,
                    'dados_anteriores' => $client->getOriginal($campo),
                    'dados_novos'      => $novoValor,
                    'data_alteracao'   => $client->updated_at->format('Y-m-d'),
                    'hora_alteracao'   => $client->updated_at->format('H:i:s'),
                ]);
            }
        });
    }

}
