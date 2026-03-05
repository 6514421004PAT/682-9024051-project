<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบขายหน้าร้าน - POS ร้านชานม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #fbbf24; border-radius: 10px; }
        .modal-active { overflow: hidden; }
        .animate-pop { animation: pop 0.2s ease-out; }
        @keyframes pop {
            0% { transform: scale(0.95); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-black text-white p-4 shadow-lg sticky top-0 z-50 border-b border-yellow-400">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-black text-yellow-400 italic tracking-tighter uppercase">ระบบจัดการร้านชานม</div>
            <div class="flex items-center space-x-6 font-bold">
                <a href="#" class="border-b-2 border-yellow-400 pb-1 text-yellow-400">หน้าขายสินค้า</a>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                    <span>จัดการสต็อก/เมนู</span>
                </button>
                <a href="{{ route('sales.summary') }}" class="text-gray-400 hover:text-white transition-colors text-sm">สรุปยอดขาย</a>
                <form method="POST" action="{{ route('logout') }}" class="ml-4">
                    @csrf
                    <button type="submit" class="bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white px-4 py-1 rounded-full text-xs transition-all border border-red-600/50 uppercase">
                        ออกจากระบบ
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6 flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-2/3 space-y-6">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border min-h-[600px]">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-black text-gray-800 border-l-8 border-yellow-400 pl-4 uppercase">เลือกเมนูเครื่องดื่ม</h2>
                    <span class="bg-gray-100 px-4 py-1 rounded-full text-xs font-bold text-gray-500">ทั้งหมด {{ count($menus) }} รายการ</span>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($menus as $menu)
                    <div onclick="addToCart('{{ $menu->menu_name }}', {{ $menu->price }})" 
                         class="bg-gray-50 p-6 rounded-[2rem] text-center cursor-pointer hover:shadow-2xl hover:-translate-y-2 transition-all border-2 border-transparent hover:border-yellow-400 group relative overflow-hidden active:scale-95">
                        <span class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-[10px] font-black shadow-sm z-10 border border-gray-100 italic uppercase">{{ $menu->size }}</span>
                        <div class="text-6xl mb-4 group-hover:rotate-12 transition-transform duration-300">
                            {{ str_contains($menu->category, 'ชา') ? '🧋' : (str_contains($menu->category, 'กาแฟ') ? '☕' : '🥤') }}
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg leading-tight mb-1 truncate">{{ $menu->menu_name }}</h3>
                        <p class="text-yellow-600 font-black text-2xl">{{ number_format($menu->price) }}.-</p>
                        <div class="mt-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-200/50 py-1 rounded-full">{{ $menu->category }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-[2.5rem] shadow-2xl flex flex-col sticky top-24 border border-gray-100 overflow-hidden min-h-[600px]">
                <div class="p-6 bg-gray-50 font-black border-b flex justify-between items-center text-gray-700 uppercase tracking-tighter">
                    <span class="flex items-center gap-2">🛒 รายการสั่งซื้อ</span>
                    <button onclick="clearCart()" id="btn-clear" class="text-xs text-red-500 hover:underline hidden font-bold">ล้างทั้งหมด</button>
                </div>
                
                <div id="cart-list" class="p-6 space-y-3 flex-grow overflow-y-auto custom-scroll flex flex-col justify-center transition-all duration-300">
                    <div class="text-center">
                        <div class="text-5xl opacity-20 mb-4 italic"></div>
                        <div class="text-gray-400 italic text-sm font-bold"></div>
                    </div>
                </div>

                <div class="p-6 bg-white border-t space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-1 italic">รูปแบบการรับ</label>
                            <select id="pos_order_type" class="w-full bg-gray-50 border rounded-xl p-3 text-xs font-bold outline-none focus:ring-2 ring-yellow-400">
                                <option value="Takeaway">กลับบ้าน</option>
                                <option value="Dine-in">ทานที่ร้าน</option>
                                <option value="Delivery">เดลิเวอรี่</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase ml-1 italic">การชำระเงิน</label>
                            <select id="pos_payment_method" class="w-full bg-gray-50 border rounded-xl p-3 text-xs font-bold outline-none focus:ring-2 ring-yellow-400">
                                <option value="Cash">เงินสด (Cash)</option>
                                <option value="PromptPay">โอนเงิน (QR)</option>
                                <option value="Credit Card">บัตรเครดิต</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-8 bg-gray-50 border-t-2 border-dashed border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-black text-gray-500 uppercase tracking-widest text-xs italic">ยอดรวมสุทธิ</span>
                        <span id="grand-total" class="text-4xl font-black text-gray-900">0.-</span>
                    </div>
                    <button id="btn-confirm" onclick="confirmOrder()" disabled 
                            class="w-full bg-gray-300 text-gray-500 py-5 rounded-[1.5rem] font-black shadow-lg transition-all text-lg uppercase">
                        ยืนยันการชำระเงิน
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="stockModal" class="opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-[100] transition-all duration-300">
        <div class="modal-overlay absolute w-full h-full bg-black/90 backdrop-blur-md" onclick="toggleModal()"></div>
        <div class="modal-container bg-[#0f0f0f] w-full max-w-6xl mx-auto rounded-[3rem] shadow-2xl z-50 overflow-hidden border border-gray-800 text-white animate-pop">
            <div class="p-10">
                <div class="flex justify-between items-center border-b border-gray-800 pb-6 mb-8">
                    <h2 class="text-3xl font-black uppercase text-yellow-400 italic tracking-tighter">จัดการคลังสินค้าและเมนู</h2>
                    <button onclick="toggleModal()" class="w-12 h-12 flex items-center justify-center rounded-full bg-gray-800 text-2xl font-bold text-gray-400 hover:text-white hover:bg-red-500 transition-all">&times;</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 overflow-y-auto max-h-[65vh] pr-4 custom-scroll">
                    <div class="space-y-6">
                        <h3 class="font-black text-xl border-l-4 border-yellow-400 pl-4 uppercase italic">รายการเมนู</h3>
                        <div class="bg-white/5 p-6 rounded-[2rem] border border-gray-800 space-y-4">
                            <input type="hidden" id="edit_menu_id">
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" id="m_name" placeholder="ชื่อเมนู" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none focus:border-yellow-400 text-white">
                                <input type="number" id="m_price" placeholder="ราคา" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none focus:border-yellow-400 text-white">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <select id="m_cat" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none focus:border-yellow-400 text-white font-bold">
                                    <option value="ชานม">ชานม</option>
                                    <option value="ชาใส">ชาใส</option>
                                    <option value="กาแฟ">กาแฟ</option>
                                    <option value="โซดา">โซดา</option>
                                </select>
                                <select id="m_size" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none focus:border-yellow-400 text-white font-bold">
                                    <option value="S">ไซส์ S</option>
                                    <option value="M" selected>ไซส์ M</option>
                                    <option value="L">ไซส์ L</option>
                                </select>
                            </div>
                            <button onclick="saveMenu()" id="btn-menu-save" class="w-full bg-yellow-400 text-black font-black py-3 rounded-xl uppercase hover:bg-yellow-500 transition-colors">บันทึกเมนู</button>
                        </div>
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-gray-800">
                                @foreach($menus as $menu)
                                <tr>
                                    <td class="py-3 font-bold">{{ $menu->menu_name }} <span class="text-xs text-gray-500 font-normal uppercase italic">({{ $menu->size }})</span></td>
                                    <td class="py-3 text-yellow-400 font-black">{{ number_format($menu->price) }}.-</td>
                                    <td class="py-3 text-right">
                                        <button onclick='editMenu(@json($menu))' class="text-blue-400 mr-2 hover:underline font-bold">แก้ไข</button>
                                        <button onclick="deleteMenu({{ $menu->id }})" class="text-red-500 hover:underline font-bold">ลบ</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-6 lg:border-l lg:border-gray-800 lg:pl-12">
                        <h3 class="font-black text-xl border-l-4 border-blue-500 pl-4 uppercase italic">คลังวัตถุดิบ</h3>
                        <div class="bg-white/5 p-6 rounded-[2rem] border border-gray-800 space-y-4">
                            <input type="hidden" id="edit_stock_id">
                            <input type="text" id="s_name" placeholder="ชื่อวัตถุดิบ (เช่น ผงชา, ไข่มุก)" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none focus:border-blue-400 text-white">
                            <div class="grid grid-cols-3 gap-4">
                                <input type="number" id="s_qty" placeholder="จำนวน" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none text-white">
                                <input type="text" id="s_unit" placeholder="หน่วย" class="w-full bg-black border border-gray-700 rounded-xl p-3 text-sm outline-none text-white">
                                <input type="number" id="s_min" placeholder="เตือนเมื่อต่ำกว่า" class="w-full bg-black border border-blue-900 rounded-xl p-3 text-sm outline-none text-blue-400">
                            </div>
                            <button onclick="saveStock()" id="btn-stock-save" class="w-full bg-blue-600 text-white font-black py-3 rounded-xl uppercase hover:bg-blue-700 transition-colors">อัปเดตสต็อก</button>
                        </div>
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-gray-800">
                                @foreach($stocks as $stock)
                                <tr>
                                    <td class="py-3">
                                        {{ $stock->product_name }}
                                        @if($stock->quantity <= ($stock->min_threshold ?? 0))
                                        <span class="ml-2 text-[8px] bg-red-600 px-1 rounded animate-pulse font-black text-white italic">ของใกล้หมด!</span>
                                        @endif
                                    </td>
                                    <td class="py-3 font-black {{ $stock->quantity <= ($stock->min_threshold ?? 0) ? 'text-red-500' : 'text-green-400' }}">
                                        {{ number_format($stock->quantity) }} {{ $stock->unit }}
                                    </td>
                                    <td class="py-3 text-right">
                                        <button onclick='editStock(@json($stock))' class="text-blue-400 mr-2 hover:underline font-bold">แก้ไข</button>
                                        <button onclick="deleteStock({{ $stock->id }})" class="text-red-500 hover:underline font-bold">ลบ</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function toggleModal() {
            const modal = document.getElementById('stockModal');
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }

        // --- Cart System ---
        function addToCart(name, price) {
            cart.push({ name: name, price: parseFloat(price) });
            updateCartUI();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartUI();
        }

        function clearCart() {
            if(confirm('ต้องการล้างรายการทั้งหมดใช่หรือไม่?')) { cart = []; updateCartUI(); }
        }

        function updateCartUI() {
            const list = document.getElementById('cart-list');
            const total = document.getElementById('grand-total');
            const btn = document.getElementById('btn-confirm');
            const btnClear = document.getElementById('btn-clear');
            
            if (cart.length === 0) {
                list.innerHTML = `<div class="text-center animate-pop"><div class="text-5xl opacity-20 mb-4 italic uppercase">ว่างเปล่า</div><div class="text-gray-400 italic text-sm font-bold tracking-tight">ยังไม่มีรายการที่เลือก...</div></div>`;
                list.classList.add('justify-center');
                total.innerText = '0.-';
                btn.disabled = true;
                btn.className = "w-full bg-gray-300 text-gray-500 py-5 rounded-[1.5rem] font-black cursor-not-allowed uppercase";
                if(btnClear) btnClear.classList.add('hidden');
                return;
            }

            if(btnClear) btnClear.classList.remove('hidden');
            list.classList.remove('justify-center');
            btn.disabled = false;
            btn.className = "w-full bg-black text-yellow-400 py-5 rounded-[1.5rem] font-black shadow-lg hover:bg-yellow-400 hover:text-black transition-all cursor-pointer text-lg uppercase active:scale-95";
            
            list.innerHTML = '';
            let sum = 0;
            cart.forEach((item, index) => {
                sum += item.price;
                list.innerHTML += `<div class="flex justify-between items-center bg-gray-50 p-4 rounded-2xl border border-gray-100 mb-2 animate-pop"><div class="text-left"><span class="font-black text-gray-800 text-sm block tracking-tight uppercase">${item.name}</span><span class="text-xs text-yellow-600 font-black tracking-widest">${item.price.toLocaleString()}.-</span></div><button onclick="removeFromCart(${index})" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-50 text-red-500 font-bold text-xl transition-colors">&times;</button></div>`;
            });
            total.innerText = sum.toLocaleString() + '.-';
        }

        // --- API Backend Calls ---

        function confirmOrder() {
            if(cart.length === 0) return;
            const btn = document.getElementById('btn-confirm');
            btn.disabled = true;
            btn.innerText = 'กำลังประมวลผล...';

            fetch("/orders/store", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ 
                    cart: cart,
                    order_type: document.getElementById('pos_order_type').value,
                    payment_method: document.getElementById('pos_payment_method').value
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) { alert('🎉 ชำระเงินเรียบร้อย!'); location.reload(); }
                else { alert('❌ ผิดพลาด: ' + data.message); btn.disabled = false; btn.innerText = 'ยืนยันการชำระเงิน'; }
            })
            .catch(() => { alert('❌ เชื่อมต่อเซิร์ฟเวอร์ไม่ได้'); btn.disabled = false; btn.innerText = 'ยืนยันการชำระเงิน'; });
        }

        function saveMenu() {
            const data = {
                id: document.getElementById('edit_menu_id').value,
                menu_name: document.getElementById('m_name').value,
                price: document.getElementById('m_price').value,
                category: document.getElementById('m_cat').value,
                size: document.getElementById('m_size').value
            };
            if(!data.menu_name || !data.price) return alert('กรุณากรอกข้อมูลให้ครบ');

            fetch("/menus/store", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify(data)
            }).then(res => res.json()).then(res => {
                if(res.success) location.reload(); else alert(res.message);
            });
        }

        function saveStock() {
            const data = {
                id: document.getElementById('edit_stock_id').value,
                product_name: document.getElementById('s_name').value,
                quantity: document.getElementById('s_qty').value,
                unit: document.getElementById('s_unit').value,
                min_threshold: document.getElementById('s_min').value
            };
            if(!data.product_name || !data.quantity) return alert('กรุณากรอกข้อมูลให้ครบ');

            fetch("/stocks/update", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify(data)
            }).then(res => res.json()).then(res => {
                if(res.success) location.reload(); else alert(res.message);
            });
        }

        function deleteMenu(id) {
            if(confirm('ลบเมนูนี้?')) {
                fetch(`/menus/${id}`, { method: "DELETE", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" } }).then(() => location.reload());
            }
        }

        function deleteStock(id) {
            if(confirm('ลบวัตถุดิบนี้?')) {
                fetch(`/stocks/${id}`, { method: "DELETE", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" } }).then(() => location.reload());
            }
        }

        function editMenu(menu) {
            document.getElementById('edit_menu_id').value = menu.id;
            document.getElementById('m_name').value = menu.menu_name;
            document.getElementById('m_price').value = menu.price;
            document.getElementById('m_cat').value = menu.category;
            document.getElementById('m_size').value = menu.size;
            document.getElementById('btn-menu-save').innerText = "อัปเดตข้อมูลเมนู";
        }

        function editStock(stock) {
            document.getElementById('edit_stock_id').value = stock.id;
            document.getElementById('s_name').value = stock.product_name;
            document.getElementById('s_qty').value = stock.quantity;
            document.getElementById('s_unit').value = stock.unit;
            document.getElementById('s_min').value = stock.min_threshold;
            document.getElementById('btn-stock-save').innerText = "อัปเดตข้อมูลสต็อก";
        }
    </script>
</body>
</html>