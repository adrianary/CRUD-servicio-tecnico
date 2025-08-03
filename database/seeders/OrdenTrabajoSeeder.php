<?php

namespace Database\Seeders;

use App\Models\OrdenTrabajo;
use App\Models\Cliente;
use App\Models\EquipoDeTrabajo;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class OrdenTrabajoSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('es_ES');

        $clientes = Cliente::pluck('id')->toArray();

        if (empty($clientes)) {
            $this->command->info('Asegúrate de ejecutar el seeder de Cliente primero.');
            return;
        }

        
        $tareasPorEspecialidad = [
            'Electricidad' => [
                'Revisión del cableado',
                'Cambio de disyuntor',
                'Instalación de toma corriente',
                'Reparación de cortocircuito',
            ],
            'Mecánica' => [
                'Ajuste de piezas móviles',
                'Cambio de bujes',
                'Lubricación de engranajes',
                'Revisión del sistema de suspensión',
            ],
            'Refrigeración' => [
                'Carga de gas refrigerante',
                'Cambio de compresor',
                'Limpieza de serpentinas',
                'Revisión de pérdidas de gas',
            ],
            'Informática' => [
                'Formateo de PC',
                'Instalación de drivers',
                'Limpieza interna',
                'Actualización del sistema operativo',
            ],
            'Telecomunicaciones' => [
                'Configuración de router',
                'Tendido de red LAN',
                'Revisión de señal',
                'Cambio de módem',
            ],
            'Plomería' => [
                'Reparación de caño roto',
                'Cambio de grifería',
                'Destape de cañerías',
                'Revisión de pérdidas de agua',
            ],
            'Otro' => [
                'Tarea general de mantenimiento',
                'Inspección preventiva',
                'Chequeo básico de funcionamiento',
            ],
        ];

        for ($i = 0; $i < 10; $i++) {
            $equipo = EquipoDeTrabajo::with('tecnicos')->inRandomOrder()->first();

            if (!$equipo || $equipo->tecnicos->isEmpty()) {
                $this->command->warn("El equipo con ID {$equipo->id} no tiene técnicos asignados. Saltando.");
                continue;
            }

           
            $tecnico = $equipo->tecnicos->random();
            $especialidad = $tecnico->especialidad;

            
            $tareas = $tareasPorEspecialidad[$especialidad] ?? $tareasPorEspecialidad['Otro'];
            $tarea = $faker->randomElement($tareas);

            OrdenTrabajo::create([
                'numero_de_orden' => 'OT-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'estado' => $faker->randomElement(['Creado', 'En proceso', 'Completado', 'Cancelado']),
                'fecha_creacion' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                'cliente_id' => $faker->randomElement($clientes),
                'equipo_de_trabajo_id' => $equipo->id,
                'tarea_realizar' => $tarea . " (Especialidad: $especialidad)",
            ]);
        }
    }
}
