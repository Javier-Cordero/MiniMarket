<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cliente')) {
            Schema::create('cliente', function (Blueprint $table): void {
                $table->increments('id_cliente');
                $table->string('nombre', 150);
                $table->string('documento', 50)->nullable()->unique('uq_cliente_documento');
                $table->string('telefono', 30)->nullable();
                $table->string('correo', 150)->nullable();
                $table->string('direccion', 255)->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamp('creado_en')->useCurrent();
                $table->timestamp('actualizado_en')->nullable()->useCurrentOnUpdate();
            });
        }

        if (! Schema::hasColumn('venta', 'id_cliente')) {
            Schema::table('venta', function (Blueprint $table): void {
                $table->unsignedInteger('id_cliente')->nullable()->after('id_usuario');
                $table->index('id_cliente', 'idx_venta_cliente');
                $table->foreign('id_cliente', 'fk_venta_cliente')
                    ->references('id_cliente')
                    ->on('cliente')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('venta', 'id_cliente')) {
            Schema::table('venta', function (Blueprint $table): void {
                $table->dropForeign('fk_venta_cliente');
                $table->dropIndex('idx_venta_cliente');
                $table->dropColumn('id_cliente');
            });
        }

        Schema::dropIfExists('cliente');
    }
};
