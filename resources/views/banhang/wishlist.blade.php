@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Sản Phẩm Yêu Thích</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Danh Sách Yêu Thích</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
            <p class="text-brand-text/60 text-sm">Nơi lưu giữ những sản phẩm bạn quan tâm</p>
        </div>

        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                @include('banhang.layout.sidebar')

                <div class="lg:col-span-3">
                    @if(count($wishlist) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">
                            @foreach($wishlist as $id => $item)
                            <div class="group bg-white rounded-3xl shadow-pink border border-brand-border/30 overflow-hidden hover:shadow-2xl transition-all duration-500 flex flex-col h-full">
                                <div class="relative aspect-[3/4] overflow-hidden bg-brand-surface">
                                    @if($item['promotion_price'] != 0)
                                        <div class="absolute top-4 left-4 bg-brand-action text-white text-[10px] font-black px-3 py-1.5 rounded-full shadow-lg z-10 uppercase tracking-widest">Sale</div>
                                    @endif
                                    <a href="{{ route('chitietsanpham', $id) }}" class="block w-full h-full">
                                        <img src="image/product/{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                                    </a>
                                    
                                    <div class="absolute top-4 right-4 z-20 opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                                        <a href="{{ route('wishlist.remove', $id) }}" class="w-10 h-10 bg-white text-rose-500 rounded-full flex items-center justify-center shadow-xl hover:bg-rose-500 hover:text-white transition-all active:scale-90" title="Xóa khỏi yêu thích">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="p-6 flex flex-col flex-grow text-center">
                                    <h3 class="font-serif font-bold text-brand-primary group-hover:text-brand-action transition-colors line-clamp-2 mb-4 h-14 leading-tight text-lg">
                                        <a href="{{ route('chitietsanpham', $id) }}">{{ $item['name'] }}</a>
                                    </h3>
                                    
                                    <div class="mt-auto pt-6 border-t border-brand-border/10">
                                        <div class="flex items-center justify-center gap-3 mb-6">
                                            @if($item['promotion_price'] != 0)
                                                <span class="text-brand-action text-xl font-bold">{{ number_format($item['promotion_price']) }}₫</span>
                                                <span class="text-brand-text/30 text-sm line-through">{{ number_format($item['unit_price']) }}₫</span>
                                            @else
                                                <span class="text-brand-primary text-xl font-bold">{{ number_format($item['unit_price']) }}₫</span>
                                            @endif
                                        </div>
                                        
                                        <a href="{{ route('addToCart', $id) }}" class="flex items-center justify-center gap-2 w-full py-4 bg-brand-surface text-brand-primary text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl hover:btn-premium hover:text-white transition-all duration-500 active:scale-95 border border-brand-border/30">
                                            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-pink border border-brand-border/30 max-w-3xl mx-auto">
                            <div class="w-24 h-24 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-8 messenger-pulse">
                                <i class="fa-solid fa-heart-circle-xmark text-5xl text-brand-action/30"></i>
                            </div>
                            <h3 class="text-2xl font-serif font-bold text-brand-primary mb-4">Danh sách yêu thích trống</h3>
                            <p class="text-brand-text/60 mb-10 max-w-md mx-auto leading-relaxed">Hãy khám phá các sản phẩm tuyệt vời của chúng tôi và lưu lại những sản phẩm bạn yêu thích nhé!</p>
                            <a href="{{ route('trangchu') }}" class="btn-premium px-12 py-4 text-white font-black uppercase tracking-[0.2em] rounded-2xl transition-all active:scale-95 inline-flex items-center gap-3">
                                Khám phá ngay <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
    </div>
</div>
@endsection
