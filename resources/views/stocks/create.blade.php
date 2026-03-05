<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มเมนูใหม่ - MILK TEA POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100">
            <div class="bg-black p-8 text-center">
                <div class="inline-block bg-white/20 p-4 rounded-full mb-4">
                    <span class="text-4xl">🧋</span>
                </div>
                <h2 class="text-2xl font-black text-white uppercase tracking-wider">เพิ่มเมนูใหม่</h2>
                <p class="text-gray-400 text-xs mt-1">เพิ่มรายการเมนูเข้าสู่ระบบ</p>
            </div>

            <div class="p-8">
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-5 rounded-lg shadow-sm">
                        <p class="font-bold text-sm mb-1">เกิดข้อผิดพลาด:</p>
                        <ul class="list-disc list-inside text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('stock.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">รหัสสินค้า (Product ID)</label>
                        <input type="text" name="product_id" value="{{ old('product_id') }}" placeholder="เช่น BT-001"
                               class="w-full bg-gray-50 border-2 border-black rounded-2xl p-4 focus:border-red-500 focus:bg-white outline-none transition-all font-medium" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">ชื่อเมนูสินค้า</label>
                        <input type="text" name="product_name" value="{{ old('product_name') }}" placeholder="เช่น ชานมไข่มุก"
                               class="w-full bg-gray-50 border-2 border-black rounded-2xl p-4 focus:border-red-500 focus:bg-white outline-none transition-all font-medium" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">ราคา (บาท)</label>
                            <input type="number" name="unit_cost" value="{{ old('unit_cost') }}" placeholder="45"
                                   class="w-full bg-gray-50 border-2 border-black rounded-2xl p-4 focus:border-red-500 focus:bg-white outline-none transition-all font-medium" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">จำนวนสต็อก</label>
                            <input type="number" name="quantity" value="{{ old('quantity') }}" placeholder="100"
                                   class="w-full bg-gray-50 border-2 border-black rounded-2xl p-4 focus:border-red-500 focus:bg-white outline-none transition-all font-medium" required>
                        </div>
                    </div>

                    <input type="hidden" name="unit" value="แก้ว">
                    <input type="hidden" name="receive_date" value="{{ date('Y-m-d') }}">

                    <div class="pt-4 space-y-3">
                        <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-black py-4 rounded-2xl shadow-xl transition-all transform active:scale-95">
                            บันทึกข้อมูลสินค้า
                        </button>
                        <a href="{{ route('stock.index') }}" class="block text-center text-gray-400 font-bold text-sm hover:text-gray-600 transition">
                            ย้อนกลับ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>