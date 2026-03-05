<div style="background-color: #121212; color: white; padding: 20px; min-height: 100vh;">
    
    <div style="max-width: 500px; margin: auto; background: #000; border: 1px solid #333; border-radius: 15px; padding: 20px;">
        <h2 style="color: #FFD700;">+ เพิ่มสินค้าใหม่</h2>
        
        <form action="{{ route('menus.store') }}" method="POST">
            @csrf
            <input type="text" name="menu_name" placeholder="ชื่อสินค้า" style="width: 100%; background: #1a1a1a; color: white; border: 1px solid #333; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
            <input type="number" name="price" placeholder="ราคา (บาท)" style="width: 100%; background: #1a1a1a; color: white; border: 1px solid #333; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
            <input type="number" name="stock_quantity" placeholder="จำนวนสต็อก" style="width: 100%; background: #1a1a1a; color: white; border: 1px solid #333; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
            
            <button type="submit" style="width: 100%; background: #FFD700; color: black; font-weight: bold; padding: 12px; border: none; border-radius: 10px; cursor: pointer;">
                บันทึกสินค้าใหม่
            </button>
        </form>
    </div>

    <table style="width: 100%; margin-top: 30px; border-collapse: collapse;">
        <thead>
            <tr style="color: #666; border-bottom: 1px solid #333;">
                <th align="left">รายการ</th>
                <th align="center">ราคา</th>
                <th align="center">สต็อก</th>
                <th align="right">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr style="border-bottom: 1px solid #222;">
                <td>{{ $menu->menu_name }}</td>
                <td align="center" style="color: #FFD700;">{{ $menu->price }}.-</td>
                <td align="center">10</td> <td align="right">
                    <span style="color: #4A90E2; cursor: pointer;">แก้ไข</span>
                    <span style="color: #E24A4A; cursor: pointer; margin-left: 10px;">ลบ</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>