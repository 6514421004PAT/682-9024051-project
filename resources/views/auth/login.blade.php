<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#f3f4f6] px-4">
        
        <div class="w-full sm:max-w-md bg-white shadow-md overflow-hidden sm:rounded-lg p-8">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700" for="email">อีเมลผู้ใช้งาน</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus 
                        class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2"
                        style="color: black !important;"> 
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700" for="password">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                        class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-2"
                        style="color: black !important;"> 
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">จดจำฉัน</span>
                    </label>
                    
                    @if (Route::has('register'))
                        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('register') }}">
                            สมัครสมาชิกใหม่
                        </a>
                    @endif
                </div>

                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        เข้าสู่ระบบ
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>