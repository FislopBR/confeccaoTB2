<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Pedido;
use App\Models\Itempedido;
$c = Cliente::firstOrCreate(['nome' => 'Teste Cliente 2']);
$p = Produto::firstOrCreate(['nome' => 'Teste Produto 2']);
$pedido = Pedido::create(['cliente_id' => $c->id, 'status' => 'em producao', 'valor_total' => 0]);
Itempedido::create(['pedido_id' => $pedido->id, 'produto_id' => $p->id, 'quantidade' => 2, 'preco_unitario' => 50]);
$pedido->valor_total = 100;
$pedido->save();
echo 'OK: ' . $pedido->id . PHP_EOL;
