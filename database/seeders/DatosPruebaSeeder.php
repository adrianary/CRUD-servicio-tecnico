<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tecnico;
use App\Models\Vehiculo;
use App\Models\EquipoDeTrabajo;

class DatosPruebaSeeder extends Seeder
{
    public function run()
    {
       
        $tecnico1 = Tecnico::create([
            'nombre' => 'Carlos Gómez',
            'especialidad' => 'Electricidad',
            'telefono' => '1122334455',
            'email' => 'carlos@example.com',
        ]);

        $tecnico2 = Tecnico::create([
            'nombre' => 'María López',
            'especialidad' => 'Mecánica',
            'telefono' => '2233445566',
            'email' => 'maria@example.com',
        ]);

        $tecnico3 = Tecnico::create([
            'nombre' => 'Julián Díaz',
            'especialidad' => 'Refrigeración',
            'telefono' => '3344556677',
            'email' => 'julian@example.com',
        ]);

        $tecnico4 = Tecnico::create([
            'nombre' => 'Lucía Fernández',
            'especialidad' => 'Mecánica',
            'telefono' => '4455667788',
            'email' => 'lucia@example.com',
        ]);

        $tecnico5 = Tecnico::create([
            'nombre' => 'Sergio Martínez',
            'especialidad' => 'Refrigeración',
            'telefono' => '5566778899',
            'email' => 'sergio@example.com',
        ]);

        $tecnico6 = Tecnico::create([
            'nombre' => 'Verónica Castro',
            'especialidad' => 'Plomería',
            'telefono' => '6677889900',
            'email' => 'veronica@example.com',
        ]);

            $tecnico7 = Tecnico::create([
            'nombre' => 'Franco Martinez',
            'especialidad' => 'Informática',
            'telefono' => '09120709777',
            'email' => 'franco@example.com',
        ]);

        $tecnico8 = Tecnico::create([
            'nombre' => 'Ana Díaz',
            'especialidad' => 'Telecomunicaciones',
            'telefono' => '1209072222',
            'email' => 'ana@example.com',
        ]);

        $tecnico9 = Tecnico::create([
            'nombre' => 'Lionel Castillo',
            'especialidad' => 'Plomería',
            'telefono' => '6677889900',
            'email' => 'lionel@example.com',
        ]);


       
        $vehiculo1 = Vehiculo::create([
            'marca' => 'Toyota',
            'modelo' => 'Hilux',
            'patente' => 'AA123BB',
            'anio' => '2020',
            'imagen' => null,
        ]);

        $vehiculo2 = Vehiculo::create([
            'marca' => 'Ford',
            'modelo' => 'Ranger',
            'patente' => 'CC456DD',
            'anio' => '2021',
            'imagen' => null,
        ]);

        $vehiculo3 = Vehiculo::create([
            'marca' => 'Volkswagen',
            'modelo' => 'Amarok',
            'patente' => 'EE789FF',
            'anio' => '2019',
            'imagen' => null,
        ]);

        $vehiculo4 = Vehiculo::create([
            'marca' => 'Renault',
            'modelo' => 'Kangoo',
            'patente' => 'GG012HH',
            'anio' => '2022',
            'imagen' => null,
        ]);

          $vehiculo5 = Vehiculo::create([
            'marca' => 'Renault',
            'modelo' => 'Kangoo',
            'patente' => 'GG017HH',
            'anio' => '2024',
            'imagen' => null,
        ]);

       
        $equipo1 = EquipoDeTrabajo::create([
            'equipo' => 'Equipo Electricidad y Mecánica',
            'vehiculo_id' => $vehiculo1->id,
        ]);

        $equipo2 = EquipoDeTrabajo::create([
            'equipo' => 'Equipo Refrigeración',
            'vehiculo_id' => $vehiculo2->id,
        ]);

        $equipo3 = EquipoDeTrabajo::create([
            'equipo' => 'Equipo Mecánica y Refrigeración',
            'vehiculo_id' => $vehiculo3->id,
        ]);

        $equipo4 = EquipoDeTrabajo::create([
            'equipo' => 'Equipo Plomería',
            'vehiculo_id' => $vehiculo4->id,
        ]);

         $equipo5 = EquipoDeTrabajo::create([
            'equipo' => 'Equipo Informática y Telecomunicaciones',
            'vehiculo_id' => $vehiculo5->id,
        ]);

       
        $equipo1->tecnicos()->attach([$tecnico1->id, $tecnico2->id]);
        $equipo2->tecnicos()->attach([$tecnico3->id, $tecnico5->id]);
        $equipo3->tecnicos()->attach([$tecnico4->id, $tecnico5->id]);
        $equipo4->tecnicos()->attach([$tecnico6->id, $tecnico9->id]);
        $equipo5->tecnicos()->attach([$tecnico7->id, $tecnico8->id]);
    }
}
