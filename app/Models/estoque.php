<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    protected $table = 'estoques';
    protected $guarded = [];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produtos_id');
    }
}
