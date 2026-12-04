<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\compras\MotivoCancelacion;
use Illuminate\Support\Facades\DB;

class MotivosCancelacionSeederTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la tabla antes de insertar (opcional, para evitar duplicados)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MotivoCancelacion::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $motivos = [
            // 🔴 MOTIVOS DE PÉRDIDA (Unidades se CANCELAN - estado_stock = 'cancelado')
            [
                'motivo' => 'Perdida',
                'descripcion' => 'Pérdida de unidades durante el proceso logístico',
                'tipo' => 'perdida',  // 👈 Agrega este campo
                'requiere_comentario' => true,  // 👈 Para saber si es obligatorio
                'orden' => 1,  // 👈 Para ordenar en el select
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Deterioro',
                'descripcion' => 'Unidades en mal estado o dañadas',
                'tipo' => 'perdida',
                'requiere_comentario' => true,
                'orden' => 2,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Robo',
                'descripcion' => 'Robo de unidades',
                'tipo' => 'perdida',
                'requiere_comentario' => true,
                'orden' => 3,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // 🟢 MOTIVOS DE LIBERACIÓN (Unidades se LIBERAN - estado_stock = 'liberado')
            [
                'motivo' => 'Cambio de proveedor',
                'descripcion' => 'Se cambió de proveedor para esta orden',
                'tipo' => 'liberacion',
                'requiere_comentario' => false,
                'orden' => 4,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Renegociación de precios',
                'descripcion' => 'Se renegociaron los precios de las unidades',
                'tipo' => 'liberacion',
                'requiere_comentario' => false,
                'orden' => 5,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Problemas aduanales',
                'descripcion' => 'Problemas con aduana que impiden la importación',
                'tipo' => 'liberacion',
                'requiere_comentario' => true,
                'orden' => 6,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Problemas de embarque',
                'descripcion' => 'Se presentaron problemas de embarque',
                'tipo' => 'liberacion',
                'requiere_comentario' => true,
                'orden' => 7,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'motivo' => 'Error en creación de OC',
                'descripcion' => 'Se cometió un error en la creación de la orden de compra',
                'tipo' => 'liberacion',
                'requiere_comentario' => true,
                'orden' => 8,
                'esta_activo' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($motivos as $motivo) {
            MotivoCancelacion::create($motivo);
        }
        
        $this->command->info('✅ ' . count($motivos) . ' motivos de cancelación insertados correctamente.');
    }
}