<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itempedido extends Model
{
    protected $guarded = [];

    // 1. CORREÇÃO DO ERRO DA TELA: Adicionando o relacionamento com Produto
    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    // 2. CORREÇÃO CRÍTICA: Apontando para o Model Pedido (e não para o PedidosTable)
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}
