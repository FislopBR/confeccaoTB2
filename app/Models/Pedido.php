<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $guarded = [];

    public function cliente()
    {
        // 3. CORREÇÃO: Removendo o 'id'. O Laravel já sabe que deve procurar a coluna 'cliente_id' automaticamente.
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        // Certifique-se de que a capitalização está igual ao nome da sua classe (Itempedido)
        return $this->hasMany(Itempedido::class);
    }
}