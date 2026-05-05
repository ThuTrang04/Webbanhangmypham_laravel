@extends('admin.layout.master')

@section('content')
<div class="mb-10">
    <h2 class="text-3xl font-black text-brand-primary tracking-tighter">Dashboard Overview</h2>
    <p class="text-brand-text/50 mt-1 font-medium italic">Hệ thống quản lý bán hàng Beauty Store.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
    <!-- Sản phẩm Card -->
    <div class="admin-card p-8 flex items-center space-x-6 hover:shadow-xl hover:shadow-brand-action/5 hover:-translate-y-1 transition-all duration-300">
        <div class="w-16 h-16 bg-brand-surface text-brand-action rounded-[2rem] flex items-center justify-center flex-shrink-0 shadow-inner">
            <i class="fa-solid fa-box-open text-3xl"></i>
        </div>
        <div>
            <p class="text-xs font-black text-brand-text/40 uppercase tracking-[0.2em]">Sản phẩm</p>
            <h3 class="text-3xl font-serif font-bold text-brand-primary mt-1">{{ $product_count }}</h3>
        </div>
    </div>

    <!-- Người dùng Card -->
    <div class="admin-card p-8 flex items-center space-x-6 hover:shadow-xl hover:shadow-emerald-500/5 hover:-translate-y-1 transition-all duration-300">
        <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-[2rem] flex items-center justify-center flex-shrink-0 shadow-inner">
            <i class="fa-solid fa-users text-3xl"></i>
        </div>
        <div>
            <p class="text-xs font-black text-brand-text/40 uppercase tracking-[0.2em]">Người dùng</p>
            <h3 class="text-3xl font-serif font-bold text-brand-primary mt-1">{{ $user_count }}</h3>
        </div>
    </div>

    <!-- Loại sản phẩm Card -->
    <div class="admin-card p-8 flex items-center space-x-6 hover:shadow-xl hover:shadow-purple-500/5 hover:-translate-y-1 transition-all duration-300">
        <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-[2rem] flex items-center justify-center flex-shrink-0 shadow-inner">
            <i class="fa-solid fa-tags text-3xl"></i>
        </div>
        <div>
            <p class="text-xs font-black text-brand-text/40 uppercase tracking-[0.2em]">Loại</p>
            <h3 class="text-3xl font-serif font-bold text-brand-primary mt-1">{{ $type_count }}</h3>
        </div>
    </div>

    <!-- Đơn hàng Card -->
    <div class="admin-card p-8 flex items-center space-x-6 hover:shadow-xl hover:shadow-orange-500/5 hover:-translate-y-1 transition-all duration-300">
        <div class="w-16 h-16 bg-orange-50 text-orange-600 rounded-[2rem] flex items-center justify-center flex-shrink-0 shadow-inner">
            <i class="fa-solid fa-receipt text-3xl"></i>
        </div>
        <div>
            <p class="text-xs font-black text-brand-text/40 uppercase tracking-[0.2em]">Đơn hàng</p>
            <h3 class="text-3xl font-serif font-bold text-brand-primary mt-1">{{ $bill_count }}</h3>
        </div>
    </div>
</div>

<div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-10">
    <div class="admin-card p-8">
        <h3 class="text-xl font-serif font-bold text-brand-primary mb-8 flex items-center">
            <i class="fa-solid fa-chart-line mr-3 text-brand-action"></i> Hoạt động gần đây
        </h3>
        <div class="space-y-6">
            <p class="text-brand-text/40 italic font-medium">Tính năng đang được cập nhật...</p>
        </div>
    </div>
    
    <div class="admin-card p-8">
        <h3 class="text-xl font-serif font-bold text-brand-primary mb-8 flex items-center">
            <i class="fa-solid fa-circle-info mr-3 text-emerald-600"></i> Thông báo hệ thống
        </h3>
        <div class="p-6 bg-brand-surface border border-brand-border/30 rounded-[2rem] text-brand-text text-sm">
            <p class="font-black text-brand-primary mb-2 uppercase tracking-widest">Chào mừng bạn đến với Beauty Store Admin!</p>
            <p class="opacity-70 leading-relaxed font-medium">Hệ thống đã được nâng cấp lên giao diện mới. Nếu có bất kỳ vấn đề gì, vui lòng liên hệ kỹ thuật.</p>
        </div>
    </div>
</div>
@endsection
