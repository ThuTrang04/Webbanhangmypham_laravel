<header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-brand-border/30">
    <!-- Top Bar -->
    <div class="bg-brand-primary text-brand-surface py-2 text-xs">
        <div class="container mx-auto px-4 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-2"><i class="fa fa-map-marker-alt text-brand-action"></i> 90-92 Lê Thị Riêng, Quận 1</span>
                <span class="hidden md:flex items-center gap-2"><i class="fa fa-phone text-brand-action"></i> 0163 296 7751</span>
            </div>
            <div class="flex items-center gap-4">
                @if(Auth::check())
                    <span class="flex items-center gap-2"><i class="fa fa-user text-brand-action"></i> Xin chào, {{Auth::user()->full_name}}</span>
                    @if(Auth::user()->level == 1)
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-action transition-colors">Quản trị</a>
                    @endif
                    <a href="{{route('logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="hover:text-brand-action transition-colors">Đăng xuất</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{route('signin')}}" class="hover:text-brand-action transition-colors">Đăng ký</a>
                    <span class="text-brand-action/30">|</span>
                    <a href="{{route('login')}}" class="hover:text-brand-action transition-colors">Đăng nhập</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container mx-auto px-4 lg:px-8 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('trangchu') }}" class="text-2xl md:text-3xl font-bold text-brand-primary tracking-wider flex items-center gap-2">
            <i class="fa-solid fa-bag-shopping text-brand-action"></i>
            MODERNSHOP
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-8">
            <a href="{{ route('trangchu') }}" class="text-brand-text hover:text-brand-primary font-medium uppercase text-sm tracking-wider transition-colors">Trang chủ</a>
            <div class="relative group">
                <a href="#" class="text-brand-text hover:text-brand-primary font-medium uppercase text-sm tracking-wider transition-colors flex items-center gap-1">
                    Sản phẩm <i class="fa fa-chevron-down text-[10px]"></i>
                </a>
                <!-- Dropdown -->
                <div class="absolute top-full left-0 mt-4 w-48 bg-white border border-brand-border shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top translate-y-2 group-hover:translate-y-0 rounded-sm">
                    @if(isset($loai_sp))
                        @foreach($loai_sp as $loai)
                        <a href="{{ route('loaisanpham', $loai->id) }}" class="block px-4 py-3 text-sm text-brand-text hover:bg-brand-surface hover:text-brand-primary transition-colors border-b border-brand-border/30 last:border-0">{{ $loai->name }}</a>
                        @endforeach
                    @endif
                </div>
            </div>
            <a href="{{ route('gioithieu') }}" class="text-brand-text hover:text-brand-primary font-medium uppercase text-sm tracking-wider transition-colors">Giới thiệu</a>
            <a href="{{ route('lienhe') }}" class="text-brand-text hover:text-brand-primary font-medium uppercase text-sm tracking-wider transition-colors">Liên hệ</a>
        </nav>

        <!-- Search & Cart -->
        <div class="flex items-center gap-6">
            <form action="{{route('search')}}" method="GET" class="hidden md:flex items-center border-b border-brand-border pb-1">
                <input type="text" name="key" placeholder="Tìm kiếm..." class="bg-transparent border-none outline-none text-sm w-40 focus:w-56 transition-all placeholder:text-brand-text/40">
                <button type="submit" class="text-brand-text hover:text-brand-primary"><i class="fa fa-search"></i></button>
            </form>

            @php
                $cartItems = session('cart', []);
                $cartTotalQty = 0;
                foreach($cartItems as $ci) {
                    $cartTotalQty += $ci['qty'];
                }
            @endphp
            <div class="relative group cursor-pointer">
                <a href="{{ route('giohang') }}" class="text-brand-text hover:text-brand-primary transition-colors flex items-center gap-2">
                    <div class="relative">
                        <i class="fa fa-shopping-cart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-brand-primary text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $cartTotalQty }}</span>
                    </div>
                </a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="lg:hidden text-2xl text-brand-text hover:text-brand-primary">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </div>
</header>
