<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🧋 ระบบจัดการสต็อกวัตถุดิบชานม
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 mb-6 rounded-lg shadow">
                <h3 class="mb-4 font-bold">เพิ่มวัตถุดิบใหม่</h3>
                <form action="{{ route('stock.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <input type="text" name="product_id" placeholder="รหัสสินค้า" class="border p-2 rounded">
                    <input type="text" name="product_name" placeholder="ชื่อวัตถุดิบ" class="border p-2 rounded">
                    <select name="category" class="border p-2 rounded">
                        <option value="ใบชา">ใบชา</option>
                        <option value="นม">นม</option>
                        <option value="ไซรัป">ไซรัป</option>
                        <option value="ท็อปปิ้ง">ท็อปปิ้ง</option>
                    </select>
                    <input type="number" name="quantity" placeholder="จำนวน" class="border p-2 rounded">
                    <input type="text" name="unit" placeholder="หน่วย (เช่น ถุง, ลัง)" class="border p-2 rounded">
                    <input type="number" step="0.01" name="purchase_price" placeholder="ราคายกบิล" class="border p-2 rounded">
                    <input type="number" step="0.01" name="unit_cost" placeholder="ต้นทุนต่อหน่วย" class="border p-2 rounded">
                    <input type="number" step="0.01" name="estimated_profit" placeholder="กำไรคาดการณ์" class="border p-2 rounded">
                    <input type="text" name="supplier_contact" placeholder="ชื่อคนขาย/เบอร์โทร" class="border p-2 rounded">
                    <input type="date" name="receive_date" class="border p-2 rounded">
                    <input type="text" name="storage_condition" placeholder="วิธีเก็บรักษา" class="border p-2 rounded">
                    
                    <button type="submit" class="bg-green-500 text-white p-2 rounded hover:bg-green-600">
                        + บันทึกสต็อก
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2">รหัส</th>
                            <th class="p-2">ชื่อวัตถุดิบ</th>
                            <th class="p-2">จำนวน</th>
                            <th class="p-2">ต้นทุน/หน่วย</th>
                            <th class="p-2">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stocks as $item)
                        <tr class="border-b">
                            <td class="p-2">{{ $item->product_id }}</td>
                            <td class="p-2">{{ $item->product_name }}</td>
                            <td class="p-2">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="p-2">{{ number_format($item->unit_cost, 2) }} ฿</td>
                            <td class="p-2">
                                <form action="{{ route('stock.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500">ลบ</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>