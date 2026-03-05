<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        try {
            // ดึงข้อมูลทั้งหมดมาแสดง (ระบุชื่อ Model ให้ชัดเจน)
            $stocks = Stock::all();
            return view('dashboard', compact('stocks'));
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Database Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            // 1. ตรวจสอบว่าเป็นการแก้ไข (มี ID) หรือเพิ่มใหม่
            $stock = Stock::find($request->id) ?? new Stock();

            // 2. จัดการข้อมูลเบื้องต้นสำหรับรายการใหม่
            if (!$request->id) {
                // สร้าง Product ID ถ้ายังไม่มี
                $stock->product_id = $request->product_id ?? 'P' . strtoupper(uniqid()); 
                // ตั้งค่าวันที่รับสินค้า (ถ้าใน Model ต้องการ)
                $stock->receive_date = $request->receive_date ?? date('Y-m-d');
            }
            
            // 3. ผูกข้อมูลจาก Request เข้ากับ Model (ต้องตรงกับฟิลด์ใน Model)
            $stock->product_name = $request->product_name;
            $stock->quantity     = $request->quantity;
            $stock->unit         = $request->unit ?? 'Unit';
            $stock->min_threshold = $request->min_threshold ?? 10;
            
            // สำคัญ: เพิ่ม unit_cost ตามที่มีใน Model
            $stock->unit_cost    = $request->unit_cost ?? 0; 

            // 4. บันทึก
            $stock->save();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            // แสดง Error ออกมาให้ชัดเจนเพื่อการ Debug
            return response()->json([
                'success' => false, 
                'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Stock::findOrFail($id);
            $item->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => $e->getMessage()
            ]);
        }
    }
}