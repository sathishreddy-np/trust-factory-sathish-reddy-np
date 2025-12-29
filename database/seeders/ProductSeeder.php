<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Das neueste iPhone mit Titanium-Gehäuse, A17 Pro Chip und ProRAW-Fotografie.',
                'price' => 1249.00,
                'stock_quantity' => 25,
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Flagship-Smartphone mit S Pen, 200 MP Kamera und Snapdragon 8 Gen 3.',
                'price' => 1349.00,
                'stock_quantity' => 18,
            ],
            [
                'name' => 'MacBook Pro 16"',
                'description' => 'Leistungsstarker Laptop mit M3 Pro Chip, Liquid Retina XDR Display und bis zu 22 Stunden Akkulaufzeit.',
                'price' => 2799.00,
                'stock_quantity' => 12,
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Premium Noise-Cancelling-Kopfhörer mit 30 Stunden Akkulaufzeit und Hi-Res Audio.',
                'price' => 399.99,
                'stock_quantity' => 45,
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'description' => 'Handheld-Konsole mit 7-Zoll OLED-Display, verbesserter Akkulaufzeit und erweitertem Standfuß.',
                'price' => 349.99,
                'stock_quantity' => 30,
            ],
            [
                'name' => 'PlayStation 5',
                'description' => 'Next-Gen-Spielekonsole mit Raytracing, 4K-Gaming und haptischem Feedback.',
                'price' => 549.99,
                'stock_quantity' => 15,
            ],
            [
                'name' => 'Xbox Series X',
                'description' => 'Leistungsstarke Konsole mit 4K-Gaming, 120 FPS und Quick Resume.',
                'price' => 499.99,
                'stock_quantity' => 20,
            ],
            [
                'name' => 'AirPods Pro 2',
                'description' => 'Kabellose In-Ear-Kopfhörer mit aktiver Geräuschunterdrückung und Spatial Audio.',
                'price' => 279.00,
                'stock_quantity' => 60,
            ],
            [
                'name' => 'iPad Air',
                'description' => '10,9-Zoll Tablet mit M2 Chip, Liquid Retina Display und Apple Pencil Support.',
                'price' => 699.00,
                'stock_quantity' => 35,
            ],
            [
                'name' => 'Samsung 55" QLED TV',
                'description' => '4K Smart TV mit Quantum Dot Technologie, HDR10+ und Tizen OS.',
                'price' => 899.99,
                'stock_quantity' => 8,
            ],
            [
                'name' => 'Dyson V15 Detect',
                'description' => 'Kabelloser Staubsauger mit Laser-Technologie, HEPA-Filter und 60 Minuten Laufzeit.',
                'price' => 749.00,
                'stock_quantity' => 22,
            ],
            [
                'name' => 'Canon EOS R6 Mark II',
                'description' => 'Spiegelreflexkamera mit 24 MP Vollformat-Sensor, 4K Video und 40 FPS Burst-Modus.',
                'price' => 2499.00,
                'stock_quantity' => 5,
            ],
            [
                'name' => 'Apple Watch Ultra 2',
                'description' => 'Robuste Smartwatch mit Titanium-Gehäuse, Action Button und bis zu 60 Stunden Akkulaufzeit.',
                'price' => 899.00,
                'stock_quantity' => 28,
            ],
            [
                'name' => 'Bose QuietComfort 45',
                'description' => 'Noise-Cancelling-Kopfhörer mit 24 Stunden Akkulaufzeit und komfortablem Tragekomfort.',
                'price' => 329.99,
                'stock_quantity' => 40,
            ],
            [
                'name' => 'DJI Mini 4 Pro',
                'description' => 'Drohne mit 4K Video, 360° Objekterkennung und bis zu 34 Minuten Flugzeit.',
                'price' => 1099.00,
                'stock_quantity' => 10,
            ],
            [
                'name' => 'Tesla Model 3 Key Fob',
                'description' => 'Offizieller Tesla-Schlüsselanhänger für Model 3 mit NFC-Technologie.',
                'price' => 179.00,
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Ergonomische Maus mit Darkfield-Sensor, 8.000 DPI und 70 Tage Akkulaufzeit.',
                'price' => 99.99,
                'stock_quantity' => 75,
            ],
            [
                'name' => 'Low Stock Product',
                'description' => 'Dieses Produkt hat niedrigen Lagerbestand für Testbenachrichtigungen.',
                'price' => 29.99,
                'stock_quantity' => 3,
            ],
            [
                'name' => 'Out of Stock Product',
                'description' => 'Dieses Produkt ist nicht auf Lager.',
                'price' => 49.99,
                'stock_quantity' => 0,
            ],
        ];

        foreach ($products as $product) {
            Product::factory()->create($product);
        }
    }
}
