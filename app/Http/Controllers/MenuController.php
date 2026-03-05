<?php

namespace App\Http\Controllers;

use App\Models\BubbleteaMenu; // ใช้ BubbleteaMenu ตามที่คุณสร้างไว้
use App\Models\Stock;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // บรรทัดที่ 15 ต้องเป็น BubbleteaMenu เท่านั้น ห้ามมีคำว่า Menu เฉยๆ
        $menus = BubbleteaMenu::all(); 
        $stocks = Stock::all();
        return view('dashboard', compact('menus', 'stocks'));
    }

    public function store(Request $request)
    {
        try {
            // ใช้ BubbleteaMenu ในการบันทึกข้อมูล
            BubbleteaMenu::updateOrCreate(
                ['id' => $request->id],
                [
                    'menu_name' => $request->menu_name,
                    'price'     => $request->price,
                    'category'  => $request->category,
                    'size'      => $request->size,
                    'is_available' => true, 
                ]
            );
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        BubbleteaMenu::destroy($id);
        return response()->json(['success' => true]);
    }
}