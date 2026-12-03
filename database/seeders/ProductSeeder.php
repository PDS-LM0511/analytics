<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['category' => 'hogar-y-cocina', 'name' => 'Cafetera italiana', 'slug' => 'cafetera-italiana', 'description' => 'Cafetera de acero inoxidable para preparar un café intenso cada mañana.', 'price' => 28.90, 'stock' => 24],
            ['category' => 'hogar-y-cocina', 'name' => 'Set de cuchillos', 'slug' => 'set-de-cuchillos', 'description' => 'Juego de tres cuchillos de cocina con mango ergonómico y hoja de acero.', 'price' => 42.50, 'stock' => 18],
            ['category' => 'hogar-y-cocina', 'name' => 'Botella térmica', 'slug' => 'botella-termica', 'description' => 'Botella reutilizable de doble pared que mantiene la temperatura durante horas.', 'price' => 19.95, 'stock' => 40],
            ['category' => 'hogar-y-cocina', 'name' => 'Lámpara de escritorio', 'slug' => 'lampara-de-escritorio', 'description' => 'Lámpara LED regulable con brazo flexible para trabajar o estudiar.', 'price' => 35.00, 'stock' => 15],
            ['category' => 'tecnologia', 'name' => 'Auriculares inalámbricos', 'slug' => 'auriculares-inalambricos', 'description' => 'Auriculares Bluetooth con sonido nítido, micrófono y estuche de carga.', 'price' => 59.90, 'stock' => 30],
            ['category' => 'tecnologia', 'name' => 'Teclado mecánico', 'slug' => 'teclado-mecanico', 'description' => 'Teclado compacto con switches táctiles y conexión USB-C.', 'price' => 74.00, 'stock' => 12],
            ['category' => 'tecnologia', 'name' => 'Ratón ergonómico', 'slug' => 'raton-ergonomico', 'description' => 'Ratón inalámbrico ergonómico con sensor de alta precisión.', 'price' => 32.90, 'stock' => 27],
            ['category' => 'tecnologia', 'name' => 'Cargador USB-C', 'slug' => 'cargador-usb-c', 'description' => 'Cargador rápido de 30 W compatible con dispositivos USB-C.', 'price' => 24.50, 'stock' => 50],
            ['category' => 'deporte-y-aire-libre', 'name' => 'Esterilla de yoga', 'slug' => 'esterilla-de-yoga', 'description' => 'Esterilla antideslizante y ligera para yoga, estiramientos y pilates.', 'price' => 26.00, 'stock' => 22],
            ['category' => 'deporte-y-aire-libre', 'name' => 'Botella deportiva', 'slug' => 'botella-deportiva', 'description' => 'Botella ligera con tapa hermética para entrenamientos y excursiones.', 'price' => 14.90, 'stock' => 35],
            ['category' => 'deporte-y-aire-libre', 'name' => 'Mochila de senderismo', 'slug' => 'mochila-de-senderismo', 'description' => 'Mochila resistente de 20 litros con compartimentos y espalda acolchada.', 'price' => 68.00, 'stock' => 10],
            ['category' => 'deporte-y-aire-libre', 'name' => 'Bandas elásticas', 'slug' => 'bandas-elasticas', 'description' => 'Pack de bandas de resistencia con diferentes niveles para entrenar en casa.', 'price' => 17.50, 'stock' => 45],
            ['category' => 'cuidado-personal', 'name' => 'Cepillo facial', 'slug' => 'cepillo-facial', 'description' => 'Cepillo facial de silicona suave para una limpieza diaria delicada.', 'price' => 21.90, 'stock' => 19],
            ['category' => 'cuidado-personal', 'name' => 'Neceser de viaje', 'slug' => 'neceser-de-viaje', 'description' => 'Neceser compacto con varios bolsillos para mantener tus básicos ordenados.', 'price' => 23.00, 'stock' => 31],
            ['category' => 'cuidado-personal', 'name' => 'Toalla de microfibra', 'slug' => 'toalla-de-microfibra', 'description' => 'Toalla suave y de secado rápido ideal para el gimnasio o viajar.', 'price' => 16.95, 'stock' => 38],
        ];

        foreach ($products as $product) {
            $categoryId = Category::query()
                ->where('slug', $product['category'])
                ->firstOrFail()
                ->id;
            unset($product['category']);

            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    ...$product,
                    'category_id' => $categoryId,
                    'image' => null,
                    'is_active' => true,
                ],
            );
        }
    }
}
