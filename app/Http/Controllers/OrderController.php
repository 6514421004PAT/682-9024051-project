<?php

namespace App\Http\Controllers;

use App\Models\BubbleteaMenu;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Order; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OrderController extends Controller
{
    // ฟังก์ชันสำหรับบันทึกการขาย
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $cart = $request->input('cart');
            $totalPrice = 0;

            if (empty($cart)) {
                return response()->json(['success' => false, 'message' => 'Cart is empty']);
            }

            // 1. สร้าง Order ขึ้นมาก่อน
            $order = Order::create([
                'order_number'   => 'INV-' . strtoupper(uniqid()),
                'total_price'    => 0, 
                'payment_method' => 'Cash',
                'status'         => 'success',
                'staff_name'     => Auth::check() ? Auth::user()->name : 'Staff',
                'created_at'     => now(),
            ]);

            foreach ($cart as $item) {
                // บวกเงินเข้ายอดรวมตามจำนวนสินค้า
                $totalPrice += (floatval($item['price']) * intval($item['quantity'] ?? 1));

                // ตัดสต็อก (ถ้าชื่อตรงกัน)
                $stock = Stock::where('product_name', $item['name'])->first();
                if ($stock && $stock->quantity > 0) {
                    $stock->decrement('quantity', intval($item['quantity'] ?? 1));
                }
            }

            // 2. อัปเดตยอดเงินรวมที่คำนวณได้จริงลงใน Order
            $order->total_price = $totalPrice;
            $order->save();

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    
    public function summary()
    {
        try {
            
            $orders = Order::orderBy('created_at', 'desc')->get();
            
           
            $totalSales = $orders->sum('total_price');
            
            
            $todaySales = $orders->filter(function($order) {
                $date = is_string($order->created_at) ? Carbon::parse($order->created_at) : $order->created_at;
                return $date->isToday();
            })->sum('total_price');
            
            $orderCount = $orders->count();

           
            return view('sales.summary', compact('orders', 'totalSales', 'todaySales', 'orderCount'));
            
        } catch (\Exception $e) {
            return "เกิดข้อผิดพลาดในการดึงข้อมูล: " . $e->getMessage();
        }
    }
}