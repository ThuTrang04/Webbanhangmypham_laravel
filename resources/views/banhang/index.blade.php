@extends('banhang.layout.master')

@section('content')
<!-- Hero Slider -->
<div class="swiper main-slider h-[500px] lg:h-[650px] overflow-hidden">
    <div class="swiper-wrapper">
        @foreach($slide as $s)
        <div class="swiper-slide relative">
            <!-- Background Image -->
            <div class="absolute inset-0">
                <img src="{{ asset('image/slide/'.$s->image) }}" class="w-full h-full object-cover" alt="Banner">
            </div>
        </div>
        @endforeach
    </div>
    <!-- Add Pagination -->
    <div class="swiper-pagination"></div>
    <!-- Add Navigation Buttons -->
    <div class="swiper-button-next !text-white !w-14 !h-14 !bg-black/20 hover:!bg-black/40 !backdrop-blur-md !rounded-full shadow-lg transition-all hidden md:flex after:!content-['']">
        <i class="fa-solid fa-chevron-right text-xl"></i>
    </div>
    <div class="swiper-button-prev !text-white !w-14 !h-14 !bg-black/20 hover:!bg-black/40 !backdrop-blur-md !rounded-full shadow-lg transition-all hidden md:flex after:!content-['']">
        <i class="fa-solid fa-chevron-left text-xl"></i>
    </div>
</div>

<!-- Main Content -->
<div class="bg-brand-surface">
    <!-- Sản Phẩm Mới -->
    <section id="new-products" class="py-16 lg:py-24">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Sản Phẩm Mới</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Khám phá những sản phẩm vừa cập bến</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{count($new_product)}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($new_product as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $new_product->links("pagination::tailwind") }}
            </div>
        </div>
    </section>

    <!-- Sản Phẩm Khuyến Mãi -->
    @if(count($sanpham_khuyenmai) > 0)
    <section class="py-16 lg:py-24 bg-white border-y border-brand-border/30 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-1/3 h-full bg-brand-primary/5 -skew-x-12 transform translate-x-1/2"></div>
        <div class="container mx-auto px-4 lg:px-8 relative z-10">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Sản Phẩm Khuyến Mãi</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Ưu đãi hấp dẫn không thể bỏ lỡ</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{count($sanpham_khuyenmai)}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($sanpham_khuyenmai as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $sanpham_khuyenmai->links("pagination::tailwind") }}
            </div>
        </div>
    </section>
    @endif
    
    <!-- Sản Phẩm Đề Nghị -->
    <section class="py-16 lg:py-24 bg-brand-surface">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="bg-brand-primary rounded-[3rem] p-12 lg:p-20 relative overflow-hidden shadow-2xl">
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-brand-action/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-brand-action/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
                
                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
                    <div class="lg:w-1/3 text-center lg:text-left">
                        <span class="text-brand-action font-black uppercase tracking-[0.3em] text-xs mb-4 block">Recommended</span>
                        <h2 class="text-3xl lg:text-5xl font-serif font-bold text-white mb-6 leading-tight">Gợi Ý Cho Bạn</h2>
                        <p class="text-brand-border/60 text-lg mb-10 max-w-md mx-auto lg:mx-0">Chúng tôi đã tuyển chọn những sản phẩm tuyệt vời nhất dành riêng cho bạn. Đừng bỏ lỡ!</p>
                        <a href="#all-products" class="inline-flex items-center gap-3 px-8 py-4 bg-brand-action text-white font-black uppercase tracking-widest rounded-2xl hover:bg-white hover:text-brand-primary transition-all duration-500 shadow-xl shadow-brand-action/20">
                            Xem tất cả <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <div class="lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($recommended_products as $item)
                        <div class="group bg-white/5 backdrop-blur-sm border border-white/10 p-6 rounded-3xl flex items-center gap-6 hover:bg-white/10 transition-all duration-500">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden flex-shrink-0">
                                <img src="{{ asset('image/product/'.$item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-white font-bold truncate mb-2">{{ $item->name }}</h3>
                                <div class="flex items-center gap-3 mb-4">
                                    @if($item->promotion_price != 0)
                                        <span class="text-brand-action font-bold">{{ number_format($item->promotion_price) }}₫</span>
                                        <span class="text-white/30 text-xs line-through">{{ number_format($item->unit_price) }}₫</span>
                                    @else
                                        <span class="text-brand-border font-bold">{{ number_format($item->unit_price) }}₫</span>
                                    @endif
                                </div>
                                <a href="{{ route('chitietsanpham', $item->id) }}" class="text-[10px] font-black uppercase tracking-widest text-brand-action hover:text-white transition-colors flex items-center gap-2">
                                    Chi tiết <i class="fa-solid fa-chevron-right text-[8px]"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tất Cả Sản Phẩm -->
    <section id="all-products" class="py-16 lg:py-24">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Tất Cả Sản Phẩm</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Bộ sưu tập đầy đủ của chúng tôi</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{$all_product->total()}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($all_product as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $all_product->links("pagination::tailwind") }}
            </div>
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .swiper-pagination-bullet-active {
        background: #ff69b4 !important;
        width: 24px !important;
        border-radius: 4px !important;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiper = new Swiper(".main-slider", {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            on: {
                init: function () {
                    document.querySelectorAll('.swiper-slide-active .slide-content').forEach(el => {
                        el.classList.add('!translate-y-0', '!opacity-100');
                    });
                },
                slideChangeTransitionStart: function () {
                    document.querySelectorAll('.slide-content').forEach(el => {
                        el.classList.remove('!translate-y-0', '!opacity-100');
                    });
                },
                slideChangeTransitionEnd: function () {
                    document.querySelectorAll('.swiper-slide-active .slide-content').forEach(el => {
                        el.classList.add('!translate-y-0', '!opacity-100');
                    });
                }
            }
        });
    });
</script>
@endsection
