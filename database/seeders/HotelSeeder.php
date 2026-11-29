<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            'WiFi' => 0,
            'TV por cable' => 0,
            'Aire acondicionado' => 80,
            'Desayuno' => 120,
            'Estacionamiento' => 50,
            'Minibar' => 150,
            'Acceso a alberca' => 0,
        ];

        $ids = [];
        foreach ($servicios as $nombre => $precio) {
            $ids[$nombre] = Servicio::updateOrCreate(
                ['nombre' => $nombre],
                ['precio' => $precio]
            )->id;
        }

        $porTipo = [
            'Sencilla' => ['WiFi', 'TV por cable'],
            'Doble'    => ['WiFi', 'TV por cable', 'Aire acondicionado', 'Desayuno'],
            'Suite'    => array_keys($servicios),
        ];

        $habitaciones = [
            ['101', 'Sencilla', 1, 850.50, 1, true],
            ['102', 'Sencilla', 1, 890.00, 1, true],
            ['201', 'Doble', 2, 1200.00, 2, true],
            ['202', 'Doble', 2, 1250.00, 2, false],
            ['203', 'Doble', 3, 1450.00, 2, true],
            ['301', 'Suite', 4, 2200.00, 3, true],
            ['302', 'Suite', 4, 2500.00, 3, false],
            ['401', 'Suite', 6, 3800.00, 4, true],
        ];

        foreach ($habitaciones as [$numero, $tipo, $capacidad, $precio, $piso, $disponible]) {
            $habitacion = Habitacion::updateOrCreate(
                ['numero' => $numero],
                [
                    'tipo' => $tipo,
                    'capacidad' => $capacidad,
                    'precio_noche' => $precio,
                    'piso' => $piso,
                    'disponible' => $disponible,
                ]
            );

            $habitacion->servicios()->syncWithoutDetaching(
                array_map(fn ($nombre) => $ids[$nombre], $porTipo[$tipo])
            );
        }
    }
}