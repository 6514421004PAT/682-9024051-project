<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;
use App\Models\Menu;
use App\Models\Order;

class BubbleTeaSeeder extends Seeder
{
    public function run()
{
    // 1. ข้อมูลสต็อก
    Stock::create([
        'product_id' => 'RAW-001',
        'product_name' => 'ผงชาไต้หวัน',
        'quantity' => 100,
        'unit' => 'ถุง',
        'unit_cost' => 150.00,
        'receive_date' => now(),
    ]);

    // 2. ข้อมูลเมนู (เพิ่มรูปเพื่อให้โชว์ในหน้า POS ได้)
    Menu::create([
        'menu_name' => 'ชานมไข่มุก',
        'price' => 35.00,
        'category' => 'เครื่องดื่ม',
        'menu_image' => 'milktea.jpg', // เอารูปชื่อนี้ไปใส่ใน public/images
        'is_available' => true,
    ]);

    // 3. ข้อมูลคำสั่งซื้อ
    Order::create([
        'order_number' => 'ORD-20240303-01',
        'total_price' => 70.00,
        'payment_method' => 'เงินสด',
        'status' => 'จ่ายแล้ว',
        'staff_name' => 'chanakan', // เลียนแบบชื่อในรูปเพื่อน
    ]);

    }
}