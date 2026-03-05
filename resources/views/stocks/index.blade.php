<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสต็อกสินค้า - ร้านชานมไข่มุก</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-gray-50">

    <div class="bg-black text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-8">
                <h1 class="text-xl font-black italic tracking-wider text-yellow-300">ร้านชานมไข่มุก</h1>
                <nav class="flex gap-6 text-sm font-bold">
                    <a href="{{ route('dashboard') }}" class="opacity-70 hover:opacity-100 transition">⬅ กลับหน้าขาย (POS)</a>
                    <a href="{{ route('stock.index') }}" class="border-b-2 border-white pb-1">จัดการสต็อก</a>
                </nav>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto p-6 lg:p-10">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-black text-gray-800"> รายการเมนู</h2>
                <p class="text-gray-500 text-sm mt-1">จัดการข้อมูลชื่อเมนู ราคา และจำนวนสินค้าคงเหลือ</p>
            </div>
            <a href="{{ route('stock.create') }}" class="bg-black hover:bg-white text-white font-bold py-3 px-8 rounded-2xl shadow-lg shadow-green-100 transition-all transform active:scale-95 flex items-center gap-2">
                <span class="text-xl">+</span> เพิ่มเมนูใหม่
            </a>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="py-5 px-6 text-black font-bold uppercase text-xs tracking-widest">สินค้า</th>
                        <th class="py-5 px-6 text-black font-bold uppercase text-xs tracking-widest text-center">ราคา</th>
                        <th class="py-5 px-6 text-black font-bold uppercase text-xs tracking-widest text-center">คงเหลือ</th>
                        <th class="py-5 px-6 text-black font-bold uppercase text-xs tracking-widest text-right">การจัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($stocks as $item)
                    <tr class="hover:bg-red-50/30 transition-colors group">
                        <td class="py-5 px-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-white transition shadow-sm">🧋</div>
                                <div>
                                    <p class="font-bold text-gray-800">{{ $item->name }}</p>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">ID: #00{{ $item->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-5 px-6 text-center">
                            <span class="text-red-600 font-black text-lg">{{ number_format($item->price, 0) }}.-</span>
                        </td>
                        <td class="py-5 px-6 text-center">
                            @php
                                // เช็คคอลัมน์ว่าในเครื่องคุณชื่อ 'quantity' หรือ 'amount' 
                                // (อิงตาม Controller ที่คุณส่งมาคือ quantity)
                                $qty = $item->quantity ?? $item->amount ?? 0;
                            @endphp
                            <span class="px-4 py-1 {{ $qty < 10 ? 'bg-red-100 text-red-600' : 'bg-blue-50 text-blue-600' }} rounded-full font-bold text-sm">
                                {{ $qty }} แก้ว
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="#" class="text-amber-500 hover:text-amber-600 font-bold text-sm bg-amber-50 px-4 py-2 rounded-xl transition">แก้ไข</a>
                                <form action="{{ route('stock.destroy', $item->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบเมนูนี้?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 font-bold text-sm bg-red-50 px-4 py-2 rounded-xl transition">ลบ</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(session('success'))
        <div class="fixed bottom-10 right-10 bg-green-600 text-white px-8 py-4 rounded-2xl shadow-2xl animate-bounce font-bold">
            ✅ {{ session('success') }}
        </div>
        @endif

    </div>

</body>
</html>