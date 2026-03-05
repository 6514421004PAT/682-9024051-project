<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BubbleteaMenu extends Model
{
    use HasFactory;

    
    protected $table = 'bubbletea_menus';

    // 2. กำหนดฟิลด์ให้เหลือ 7 ฟิลด์หลัก (ตามแผน Menus 7 ฟิลด์)
    protected $fillable = [
        'menu_name',    // ชื่อเมนู
        'category',     // หมวดหมู่
        'price',        // ราคาขาย
        'size',         // ขนาด (S/M/L)
        'is_available', // สถานะ (เปิด/ปิด)
        'image_path'    // พาธรูปภาพ
    ];

    
    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];
}