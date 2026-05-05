<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Beauty Store</title>
    <base href="{{ asset('') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#831843',
                            action: '#db2777',
                            surface: '#fff5f7',
                            text: '#4c0519',
                            border: '#fbcfe8',
                            gold: '#d4af37'
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-[#fff5f7] text-[#4c0519] antialiased; }
        }
        @layer components {
            .nav-link { @apply flex items-center px-4 py-3 rounded-xl hover:bg-brand-primary transition-all text-brand-border/60 font-medium; }
            .nav-link.active { @apply bg-brand-action text-white shadow-lg shadow-brand-action/20 font-bold; }
            .admin-card { @apply bg-white rounded-3xl shadow-sm border border-brand-border/30 overflow-hidden; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 w-64 bg-brand-primary text-brand-border/80 transition-transform duration-300 transform md:translate-x-0 -translate-x-full z-30 shadow-2xl" id="sidebar">
        <div class="p-8 border-b border-brand-border/10">
            <h1 class="text-white text-2xl font-black tracking-tighter flex items-center gap-2">
                <i class="fa-solid fa-wand-sparkles text-brand-action"></i>
                <span>Beauty <span class="text-brand-action block text-sm font-bold tracking-widest uppercase mt-0.5">Admin</span></span>
            </h1>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge w-6"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.slide.list') }}" class="nav-link {{ Request::is('admin/slide*') ? 'active' : '' }}">
                <i class="fa-solid fa-images w-6"></i> <span>Slide Banner</span>
            </a>
            <a href="{{ route('admin.product.list') }}" class="nav-link {{ Request::is('admin/sanpham*') ? 'active' : '' }}">
                <i class="fa-solid fa-box w-6"></i> <span>Sản phẩm</span>
            </a>
            <a href="{{ route('admin.category.list') }}" class="nav-link {{ Request::is('admin/loaisanpham*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group w-6"></i> <span>Loại sản phẩm</span>
            </a>
            <a href="{{ route('admin.user.list') }}" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}">
                <i class="fa-solid fa-users w-6"></i> <span>Người dùng</span>
            </a>
            <a href="{{ route('admin.order.list') }}" class="nav-link {{ Request::is('admin/donhang*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt w-6"></i> <span>Đơn hàng</span>
            </a>
            <a href="{{ route('admin.contact.list') }}" class="nav-link {{ Request::is('admin/lienhe*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope w-6"></i> <span>Liên hệ</span>
            </a>
            <a href="{{ route('admin.coupon.list') }}" class="nav-link {{ Request::is('admin/coupon*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket w-6"></i> <span>Mã giảm giá</span>
            </a>
            <div class="h-px bg-brand-border/10 my-4 mx-2"></div>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::is('admin/settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gears w-6"></i> <span>Cấu hình</span>
            </a>
        </nav>
    </aside>

    <!-- Overlay -->
    <div class="fixed inset-0 bg-brand-primary/40 backdrop-blur-sm z-20 md:hidden hidden" id="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="md:ml-64 flex flex-col min-h-screen">
        <!-- Top Nav -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-brand-border/20 flex items-center justify-between px-8 sticky top-0 z-10 shadow-sm">
            <button class="md:hidden p-2 -ml-2 text-brand-primary hover:text-brand-action" id="mobile-menu-button">
                <i class="fa-solid fa-bars-staggered text-xl"></i>
            </button>
            
            <div class="flex items-center space-x-6 ml-auto">
                <a href="{{ route('trangchu') }}" target="_blank" class="text-sm font-bold text-brand-text/60 hover:text-brand-action transition-colors flex items-center px-4 py-2 bg-brand-surface rounded-full border border-brand-border/30">
                    <i class="fa-solid fa-eye mr-2"></i> Website
                </a>
                <div class="h-6 w-px bg-brand-border/20"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center text-sm font-black text-rose-600 hover:text-rose-700 transition-colors uppercase tracking-widest">
                        <i class="fa-solid fa-power-off mr-2"></i> Thoát
                    </button>
                </form>
            </div>
        </header>

        <main class="p-8 flex-1">
            @yield('content')
        </main>

        <footer class="p-8 border-t border-slate-200 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} Beauty Store Admin Panel. All rights reserved.
        </footer>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileMenuButton = document.getElementById('mobile-menu-button');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        mobileMenuButton?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);
    </script>
</body>
</html>
