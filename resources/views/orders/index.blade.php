<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานยอดขาย - POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-gray-50">
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">📊 รายงานยอดขาย</h1>
            <a href="{{ route('dashboard') }}" class="bg-black text-white px-6 py-2 rounded-full font-bold text-sm hover:bg-gray-800 transition">กลับหน้าขาย</a>
        </div>

        <div class="bg-black text-white p-8 rounded-3xl shadow-2xl mb-8 flex justify-between items-center">
            <div>
                <p class="text-yellow-300 font-bold uppercase text-xs tracking-widest mb-1">ยอดขายรวมทั้งหมด</p>
                <h2 class="text-5xl font-black">{{ number_format($grandTotal, 2) }} <span class="text-xl">บาท</span></h2>
            </div>
            <div class="text-right">
                <p class="opacity-60 text-sm">จำนวนรายการทั้งหมด</p>
                <p class="text-2xl font-bold">{{ count($orders) }} ออเดอร์</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">เลขที่ออเดอร์</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">พนักงานขาย</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">วันที่/เวลา</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400 text-right">ยอดสุทธิ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-5 font-bold text-gray-800">{{ $order->order_number }}</td>
                        <td class="p-5 text-gray-600 text-sm italic">{{ $order->user->name ?? 'ไม่ระบุ' }}</td>
                        <td class="p-5 text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-5 text-right font-black text-lg">{{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>