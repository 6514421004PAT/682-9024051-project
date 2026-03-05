<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สรุปยอดขาย - ร้านชานมไข่มุก</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-black text-white p-4 shadow-lg mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-black text-yellow-400 italic">ยอดรวมสะสม</div>
            <a href="/dashboard" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl transition-all">กลับหน้าเมนู</a>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-yellow-400">
                <p class="text-gray-500 text-sm font-bold uppercase">ยอดขายวันนี้</p>
                <h2 class="text-4xl font-black text-gray-800">{{ number_format($todaySales) }} <span class="text-lg">฿</span></h2>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-black">
                <p class="text-gray-500 text-sm font-bold uppercase">ออเดอร์ทั้งหมด</p>
                <h2 class="text-4xl font-black text-gray-800">{{ number_format($orderCount) }} <span class="text-lg">รายการ</span></h2>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border-b-4 border-green-500">
                <p class="text-gray-500 text-sm font-bold uppercase">ยอดรวมสะสม</p>
                <h2 class="text-4xl font-black text-green-600">{{ number_format($totalSales) }} <span class="text-lg">฿</span></h2>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border overflow-hidden">
            <div class="p-6 border-b bg-gray-50">
                <h3 class="font-bold text-xl">ประวัติการสั่งซื้อล่าสุด</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm">
                            <th class="p-4">เลขที่บิล</th>
                            <th class="p-4">วัน-เวลา</th>
                            <th class="p-4">พนักงาน</th>
                            <th class="p-4">การชำระเงิน</th>
                            <th class="p-4 text-right">ยอดเงิน</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($orders as $order)
                        <tr class="hover:bg-yellow-50/50 transition-colors">
                            <td class="p-4 font-bold text-blue-600">#{{ $order->order_number }}</td>
                            <td class="p-4 text-gray-600">
                                {{-- ใช้ Helper date() เพื่อป้องกัน Error format() --}}
                                {{ date('d/m/Y H:i', strtotime($order->created_at)) }}
                            </td>
                            <td class="p-4 font-medium">{{ $order->staff_name }}</td>
                            <td class="p-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                    {{ $order->payment_method }}
                                </span>
                            </td>
                            <td class="p-4 text-right font-black text-lg">
                                {{ number_format($order->total_price) }}.-
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-400 italic">ยังไม่มีข้อมูลการขายในขณะนี้</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>