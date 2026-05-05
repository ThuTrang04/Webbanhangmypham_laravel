@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Lịch Sử Mua Hàng</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Đơn Hàng Của Tôi</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
        </div>

        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                @include('banhang.layout.sidebar')

                <div class="lg:col-span-3">
                    @if(count($bills) > 0)
                        <div class="bg-white rounded-3xl shadow-pink border border-brand-border/30 overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-brand-surface border-b border-brand-border/30 text-[10px] font-black uppercase tracking-[0.2em] text-brand-primary">
                                        <tr>
                                            <th class="px-8 py-5">Đơn hàng</th>
                                            <th class="px-8 py-5">Ngày đặt</th>
                                            <th class="px-8 py-5">Giá trị</th>
                                            <th class="px-8 py-5">Thanh toán</th>
                                            <th class="px-8 py-5">Trạng thái</th>
                                            <th class="px-8 py-5 text-right">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-border/10 text-sm font-medium text-brand-text">
                                        @foreach($bills as $b)
                                        <tr class="hover:bg-brand-surface/50 transition-all duration-300">
                                            <td class="px-8 py-6 font-black text-brand-action">#{{ $b->id }}</td>
                                            <td class="px-8 py-6 text-brand-text/60 italic">{{ date('d/m/Y', strtotime($b->date_order)) }}</td>
                                            <td class="px-8 py-6 font-serif font-bold text-lg text-brand-primary">{{ number_format($b->total) }}₫</td>
                                            <td class="px-8 py-6">
                                                <span class="px-3 py-1.5 rounded-full bg-brand-surface text-[10px] font-black uppercase tracking-widest text-brand-primary border border-brand-border/30">
                                                    {{ $b->payment }}
                                                </span>
                                            </td>
                                            <td class="px-8 py-6">
                                                @if($b->status == 0)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 text-[10px] font-black uppercase tracking-widest text-amber-600 border border-amber-100">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span> Chờ xử lý
                                                    </span>
                                                @elseif($b->status == 1)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-[10px] font-black uppercase tracking-widest text-blue-600 border border-blue-100">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> Đã xác nhận
                                                    </span>
                                                @elseif($b->status == 2)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigo-50 text-[10px] font-black uppercase tracking-widest text-indigo-600 border border-indigo-100">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span> Đang giao
                                                    </span>
                                                @elseif($b->status == 3)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-[10px] font-black uppercase tracking-widest text-emerald-600 border border-emerald-100">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Hoàn thành
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 text-[10px] font-black uppercase tracking-widest text-rose-600 border border-rose-100">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Đã hủy
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-6 text-right">
                                                <a href="{{ route('my_order_detail', $b->id) }}" class="inline-flex items-center justify-center w-10 h-10 bg-brand-surface text-brand-primary rounded-xl hover:btn-premium hover:text-white transition-all active:scale-90 border border-brand-border/30 group">
                                                    <i class="fa-solid fa-chevron-right group-hover:translate-x-0.5 transition-transform"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-[2.5rem] p-16 text-center shadow-pink border border-brand-border/30">
                            <div class="w-20 h-20 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fa-solid fa-box-open text-3xl text-brand-text/20"></i>
                            </div>
                            <h3 class="text-xl font-serif font-bold text-brand-primary mb-4">Bạn chưa có đơn hàng nào</h3>
                            <p class="text-brand-text/60 mb-8">Hãy bắt đầu mua sắm để nhận được những ưu đãi tốt nhất từ chúng tôi.</p>
                            <a href="{{ route('trangchu') }}" class="btn-premium px-12 py-4 text-white font-black uppercase tracking-[0.2em] rounded-2xl transition-all active:scale-95 inline-flex items-center gap-3">
                                Khám phá sản phẩm <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
    </div>
</div>
@endsection
