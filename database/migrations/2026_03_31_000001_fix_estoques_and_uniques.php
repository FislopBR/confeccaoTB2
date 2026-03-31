<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('estoques', function (Blueprint $table) {
            if (Schema::hasColumn('estoques', 'estoque_id')) {
                $table->dropForeign(['estoque_id']);
                $table->dropColumn('estoque_id');
            }
        });

        // Remove duplicates before applying UNIQUE constraint for product name.
        $duplicateProductNames = \DB::table('produtos')
            ->select('nome')
            ->groupBy('nome')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('nome');

        foreach ($duplicateProductNames as $nome) {
            $ids = \DB::table('produtos')
                ->where('nome', $nome)
                ->orderBy('id')
                ->pluck('id')
                ->toArray();

            // Keep the first and delete the rest
            array_shift($ids);
            if (! empty($ids)) {
                \DB::table('produtos')->whereIn('id', $ids)->delete();
            }
        }

        Schema::table('produtos', function (Blueprint $table) {
            if (! Schema::hasColumn('produtos', 'nome')) {
                return;
            }

            $table->unique('nome', 'produtos_nome_unique');
        });

        Schema::table('clientes', function (Blueprint $table) {
            if (! Schema::hasColumn('clientes', 'nome')) {
                return;
            }

            $table->unique('nome', 'clientes_nome_unique');
        });

        Schema::table('fornecedor', function (Blueprint $table) {
            if (! Schema::hasColumn('fornecedor', 'nome')) {
                return;
            }

            $table->unique('nome', 'fornecedor_nome_unique');
        });

        Schema::table('insumos', function (Blueprint $table) {
            if (! Schema::hasColumn('insumos', 'nome')) {
                return;
            }

            $table->unique('nome', 'insumos_nome_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estoques', function (Blueprint $table) {
            if (! Schema::hasColumn('estoques', 'estoque_id')) {
                $table->unsignedBigInteger('estoque_id')->nullable();
            }
        });

        Schema::table('produtos', function (Blueprint $table) {
            $table->dropUnique('produtos_nome_unique');
        });

        Schema::table('clientes', function (Blueprint $table) {
            $table->dropUnique('clientes_nome_unique');
        });

        Schema::table('fornecedor', function (Blueprint $table) {
            $table->dropUnique('fornecedor_nome_unique');
        });

        Schema::table('insumos', function (Blueprint $table) {
            $table->dropUnique('insumos_nome_unique');
        });
    }
};