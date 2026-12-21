<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Siembra el catálogo de servicios y un cliente demo.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@tintoreria.test'],
            [
                'nombre' => 'Cliente',
                'apellido' => 'Demo',
                'telefono' => '3312345678',
                'password' => Hash::make('password'),
            ]
        );

        $servicios = [
            ['lavado', 'Lavado de ropa por kilo', 'Lavado profesional por kilo con detergentes biodegradables, secado controlado y doblado listo para guardar. Ideal para ropa de uso diario.', 45, 80],
            ['seco', 'Limpieza en seco', 'Tratamiento en seco para prendas delicadas, trajes y telas que no pueden lavarse con agua. Cuidamos fibras, botones y forros.', 120, 40],
            ['planchado', 'Planchado profesional', 'Planchado a vapor con acabado impecable para camisas, blusas, pantalones y prendas de vestir. Entrega doblada o en gancho.', 35, 60],
            ['express', 'Servicio Express', 'Recolección, limpieza y entrega el mismo día para esos momentos en los que no puedes esperar. Sujeto a disponibilidad.', 90, 25],
            ['edredon', 'Lavado de edredones', 'Lavado especializado para edredones, cobijas y cobertores de cualquier tamaño, con secado a temperatura controlada.', 150, 20],
            ['tenis', 'Limpieza de tenis', 'Lavado y desinfección de tenis por separado: limpieza de corte, suela y cordones, con secado que evita deformaciones.', 110, 30],
            ['traje', 'Tintorería de trajes', 'Limpieza especializada de trajes completos, sacos y pantalones de vestir, con planchado profesional y protección de telas.', 180, 18],
            ['vestido', 'Vestidos de fiesta y novia', 'Cuidado artesanal para vestidos de fiesta, XV años y novia: limpieza delicada, vaporizado y empaque protector.', 350, 8],
            ['tapiz', 'Tapicería y alfombras', 'Limpieza profunda a domicilio o en tienda para sillones, sillas, alfombras y tapetes, con productos que cuidan la tela.', 250, 12],
            ['cortinas', 'Lavado de cortinas', 'Desmontaje opcional, lavado según el tipo de tela y planchado para que tus cortinas luzcan como nuevas.', 130, 22],
        ];

        foreach ($servicios as [$slug, $nombre, $descripcion, $precio, $existencia]) {
            Producto::updateOrCreate(
                ['nombre' => $nombre],
                [
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'existencia' => $existencia,
                    'imagen1' => "/images/servicios/{$slug}-1.jpg",
                    'imagen2' => "/images/servicios/{$slug}-2.jpg",
                    'imagen3' => "/images/servicios/{$slug}-3.jpg",
                ]
            );
        }
    }
}
