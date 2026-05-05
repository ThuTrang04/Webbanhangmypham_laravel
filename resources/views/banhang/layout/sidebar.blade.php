<!-- Sidebar -->
<div class="lg:col-span-1">
    <div class="bg-white rounded-3xl shadow-pink border border-brand-border/30 overflow-hidden sticky top-24">
        <div class="p-8 text-center border-b border-brand-border/10">
            <div class="relative w-24 h-24 rounded-full border-4 border-white shadow-xl mx-auto mb-4 overflow-hidden group">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->full_name) }}&background=831843&color=ffffff&size=128" alt="{{ Auth::user()->full_name }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-brand-primary/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <i class="fa-solid fa-camera text-white"></i>
                </div>
            </div>
            <h2 class="text-xl font-serif font-bold text-brand-primary line-clamp-1">{{ Auth::user()->full_name }}</h2>
            <p class="text-sm text-brand-text/50 font-medium">{{ Auth::user()->email }}</p>
        </div>
        <nav class="p-4 space-y-1">
            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 {{ Request::is('profile') ? 'bg-brand-action text-white font-bold shadow-lg shadow-pink/30' : 'text-brand-text/70 hover:bg-brand-surface font-semibold' }} rounded-2xl transition-all">
                <i class="fa-solid fa-user"></i> Hồ sơ cá nhân
            </a>
            <a href="{{ route('my_orders') }}" class="flex items-center gap-3 px-4 py-3 {{ Request::is('my-orders') || Request::is('my-order-detail/*') ? 'bg-brand-action text-white font-bold shadow-lg shadow-pink/30' : 'text-brand-text/70 hover:bg-brand-surface font-semibold' }} rounded-2xl transition-all">
                <i class="fa-solid fa-box"></i> Đơn hàng của tôi
            </a>
            <a href="{{ route('wishlist') }}" class="flex items-center gap-3 px-4 py-3 {{ Request::is('wishlist') ? 'bg-brand-action text-white font-bold shadow-lg shadow-pink/30' : 'text-brand-text/70 hover:bg-brand-surface font-semibold' }} rounded-2xl transition-all">
                <i class="fa-solid fa-heart"></i> Sản phẩm yêu thích
            </a>
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 text-rose-500 hover:bg-rose-50 font-semibold rounded-2xl transition-all w-full text-left">
                    <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                </button>
            </form>
        </nav>
    </div>
</div>
