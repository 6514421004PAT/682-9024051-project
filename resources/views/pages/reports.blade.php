<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex items-center gap-3 mb-8">
            <div class="bg-red-100 p-3 rounded-xl"><span class="text-2xl"></span></div>
            <h2 class="text-3xl font-black text-red-700 tracking-tight">สรุปรายงานยอดขาย</h2>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-red-50 mb-8">
            <form action="{{ route('reports') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <div class="w-full md:w-1/3">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">ตั้งแต่วันที่</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full border-gray-300 rounded-xl focus:ring-red-500 text-gray-700 font-bold">
                </div>
                <div class="w-full md:w-1/3">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">ถึงวันที่</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full border-gray-300 rounded-xl focus:ring-red-500 text-gray-700 font-bold">
                </div>
                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" class="bg-red-600 text-white px-8 py-2.5 rounded-xl font-bold shadow-md hover:bg-red-700 transition flex-1 md:flex-none flex items-center justify-center gap-2">
                        ค้นหา
                    </button>
                    <a href="{{ route('reports') }}" class="bg-gray-100 text-gray-600 px-6 py-2.5 rounded-xl font-bold shadow-sm hover:bg-gray-200 transition flex items-center justify-center flex-1 md:flex-none">
                        รีเซ็ต
                    </a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gradient-to-br from-red-600 to-red-500 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-red-100 font-bold uppercase tracking-widest text-sm mb-2">ยอดขายรวม</p>
                    <h3 class="text-5xl font-black">{{ number_format($totalRevenue, 2) }} <span class="text-2xl">฿</span></h3>
                </div>
                <div class="absolute -bottom-4 -right-4 text-8xl opacity-20">💰</div>
            </div>

            <div class="bg-white border-2 border-red-100 rounded-3xl p-8 shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-sm mb-2">บิลที่ปิดการขายแล้ว</p>
                    <h3 class="text-5xl font-black text-gray-800">{{ $totalBills }} <span class="text-2xl text-gray-400">บิล</span></h3>
                </div>
                <div class="absolute -bottom-4 -right-4 text-8xl opacity-10"></div>
            </div>
        </div>

        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-red-50">
            <div class="bg-gray-50 p-6 border-b border-gray-100">
                <h3 class="text-xl font-black text-gray-800 flex items-center gap-2">
                    <span></span> จัดอันดับเมนูขายดี 
                    @if($startDate && $endDate)
                       
                    @endif
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white text-gray-400 uppercase text-[11px] font-bold tracking-widest border-b">
                        <tr>
                            <th class="p-5 text-center w-24">อันดับ</th>
                            <th class="p-5 text-left">ชื่อเมนู</th>
                            <th class="p-5 text-center">จำนวนที่ขายได้</th>
                            <th class="p-5 text-right pr-8">รายได้รวม</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $rank = 1; @endphp
                        @forelse($bestSellers as $menuName => $data)
                            <tr class="hover:bg-red-50/30 transition-colors">
                                <td class="p-5 text-center">
                                    @if($rank == 1) <span class="text-2xl">🥇</span>
                                    @elseif($rank == 2) <span class="text-2xl">🥈</span>
                                    @elseif($rank == 3) <span class="text-2xl">🥉</span>
                                    @else <span class="font-bold text-gray-400">{{ $rank }}</span>
                                    @endif
                                </td>
                                <td class="p-5 font-black text-gray-800 text-base">{{ $menuName }}</td>
                                <td class="p-5 text-center font-bold text-blue-600 text-lg">{{ $data['quantity'] }}</td>
                                <td class="p-5 text-right pr-8 font-black text-green-600 text-lg">+{{ number_format($data['revenue'], 2) }} ฿</td>
                            </tr>
                            @php $rank++; @endphp
                        @empty
                            <tr>
                                <td colspan="4" class="p-10 text-center text-gray-400 font-bold italic">
                                    ยังไม่มีข้อมูลยอดขายในช่วงเวลานี้
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>