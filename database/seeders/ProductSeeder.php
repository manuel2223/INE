<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $aRegister = [
    [
        'id' => 1,
        'name' => 'Cuaderno Oxford',
        'image' => 'cuadernoazul.jpg',
        'description' => 'Un gran cuaderno para todas tus necesidades de escritura.',
        'price' => 4.99,
    ],
    [
        'id' => 2,
        'name' => 'Lapices Staedler',
        'image' => 'lapizstaedler.jpeg',
        'description' => 'Producto de alta calidad, ideal para dibujo y escritura.',
        'price' => 1.99,
    ],
    [
        'id' => 3,
        'name' => 'Boligrafos Pilot',
        'image' => 'bolipilot.jpg',
        'description' => 'Aprecia la suavidad y precisión en cada trazo.',
        'price' => 3.99,
    ],
    [
        'id' => 4,
        'name' => 'Goma Milan',
        'image' => 'gomamilan.jpg',
        'description' => 'Hecha de materiales reciclados, cuida el planeta mientras corriges tus errores.',
        'price' => 1.49,
    ],
    [
        'id' => 5,
        'name' => 'Subrayador Stabilo',
        'image' => 'subrayadorstabilo.jpg',
        'description' => 'Distintas tonalidades fluorescentes para resaltar lo importante.',
        'price' => 4.49,
    ],
    [
        'id' => 6,
        'name' => 'Sacapuntas Maped',
        'image' => 'sacapuntas.jpg',
        'description' => 'Innovador diseño sin depósito, fácil de usar y transportar.',
        'price' => 2.99,
    ]
];
// 🔁 Recorremos el array e insertamos o actualizamos cada producto
foreach ($aRegister as $register) {
    Product::updateOrCreate(
        ['id' => $register['id']], // condición de búsqueda
        $register // datos a insertar o actualizar
    );
}

    }
}
