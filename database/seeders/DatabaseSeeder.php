<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 25 dummy products for testing pagination
        $products = [
            ['name' => 'Laptop ASUS ROG', 'category' => 'Electronics', 'price' => 15000000, 'stock' => 10, 'description' => 'Gaming laptop with high-end specifications'],
            ['name' => 'iPhone 15 Pro Max', 'category' => 'Electronics', 'price' => 20000000, 'stock' => 15, 'description' => 'Latest iPhone with advanced camera system'],
            ['name' => 'Samsung Galaxy S24 Ultra', 'category' => 'Electronics', 'price' => 18000000, 'stock' => 20, 'description' => 'Flagship Android smartphone'],
            ['name' => 'Sony WH-1000XM5', 'category' => 'Audio', 'price' => 5000000, 'stock' => 30, 'description' => 'Premium noise-cancelling headphones'],
            ['name' => 'iPad Pro 12.9"', 'category' => 'Electronics', 'price' => 16000000, 'stock' => 12, 'description' => 'Professional tablet with M2 chip'],
            ['name' => 'MacBook Pro 16"', 'category' => 'Electronics', 'price' => 35000000, 'stock' => 8, 'description' => 'High-performance laptop for professionals'],
            ['name' => 'Nintendo Switch OLED', 'category' => 'Gaming', 'price' => 4500000, 'stock' => 25, 'description' => 'Portable gaming console'],
            ['name' => 'PlayStation 5', 'category' => 'Gaming', 'price' => 7500000, 'stock' => 5, 'description' => 'Next-gen gaming console'],
            ['name' => 'Xbox Series X', 'category' => 'Gaming', 'price' => 7000000, 'stock' => 7, 'description' => 'Powerful gaming console'],
            ['name' => 'AirPods Pro 2', 'category' => 'Audio', 'price' => 3500000, 'stock' => 40, 'description' => 'Wireless earbuds with ANC'],
            ['name' => 'Samsung Smart TV 65"', 'category' => 'Electronics', 'price' => 12000000, 'stock' => 6, 'description' => '4K QLED Smart Television'],
            ['name' => 'Dell XPS 15', 'category' => 'Electronics', 'price' => 22000000, 'stock' => 9, 'description' => 'Premium ultrabook for professionals'],
            ['name' => 'GoPro Hero 12', 'category' => 'Camera', 'price' => 6000000, 'stock' => 18, 'description' => 'Action camera for adventure'],
            ['name' => 'Canon EOS R6', 'category' => 'Camera', 'price' => 28000000, 'stock' => 4, 'description' => 'Professional mirrorless camera'],
            ['name' => 'DJI Mini 3 Pro', 'category' => 'Camera', 'price' => 9000000, 'stock' => 11, 'description' => 'Compact drone with 4K camera'],
            ['name' => 'Logitech MX Master 3S', 'category' => 'Accessories', 'price' => 1500000, 'stock' => 50, 'description' => 'Premium wireless mouse'],
            ['name' => 'Keychron K8 Pro', 'category' => 'Accessories', 'price' => 2000000, 'stock' => 35, 'description' => 'Mechanical keyboard'],
            ['name' => 'LG UltraWide Monitor 34"', 'category' => 'Electronics', 'price' => 8000000, 'stock' => 14, 'description' => 'Curved ultrawide monitor'],
            ['name' => 'Bose SoundLink Revolve+', 'category' => 'Audio', 'price' => 4000000, 'stock' => 22, 'description' => 'Portable Bluetooth speaker'],
            ['name' => 'Kindle Paperwhite', 'category' => 'Electronics', 'price' => 2500000, 'stock' => 28, 'description' => 'E-reader with backlight'],
            ['name' => 'Apple Watch Series 9', 'category' => 'Wearable', 'price' => 6500000, 'stock' => 19, 'description' => 'Advanced smartwatch'],
            ['name' => 'Fitbit Charge 6', 'category' => 'Wearable', 'price' => 2200000, 'stock' => 33, 'description' => 'Fitness tracker'],
            ['name' => 'Ring Video Doorbell', 'category' => 'Smart Home', 'price' => 1800000, 'stock' => 26, 'description' => 'Smart doorbell with camera'],
            ['name' => 'Philips Hue Starter Kit', 'category' => 'Smart Home', 'price' => 3000000, 'stock' => 17, 'description' => 'Smart lighting system'],
            ['name' => 'Anker PowerCore 20000mAh', 'category' => 'Accessories', 'price' => 500000, 'stock' => 60, 'description' => 'High-capacity power bank'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}