@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col items-center text-center mb-12">
                <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Quản Lý Tài Khoản</span>
                <h1 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Thông Tin Cá Nhân</h1>
                <div class="w-16 h-1 bg-brand-action mt-4"></div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-100 text-rose-800 px-6 py-4 rounded-2xl mb-8 shadow-sm">
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                @include('banhang.layout.sidebar')

                <!-- Main Form -->
                <div class="lg:col-span-3">
                    <form action="{{ route('profile.update') }}" method="POST" class="bg-white rounded-3xl shadow-pink border border-brand-border/30 overflow-hidden">
                        @csrf
                        <div class="p-8 lg:p-12 space-y-8">
                            <div>
                                <h3 class="text-xl font-serif font-bold text-brand-primary mb-6 flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-brand-surface text-brand-action flex items-center justify-center text-sm">01</span>
                                    Thông tin cơ bản
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="col-span-2 md:col-span-1">
                                        <label class="block text-sm font-bold text-brand-text mb-2 uppercase tracking-wider">Họ tên <span class="text-rose-500">*</span></label>
                                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="w-full px-5 py-4 rounded-2xl bg-brand-surface border border-brand-border/50 focus:ring-4 focus:ring-brand-action/10 focus:border-brand-action outline-none transition-all font-medium">
                                    </div>
                                    <div class="col-span-2 md:col-span-1">
                                        <label class="block text-sm font-bold text-brand-text mb-2 uppercase tracking-wider">Số điện thoại</label>
                                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-5 py-4 rounded-2xl bg-brand-surface border border-brand-border/50 focus:ring-4 focus:ring-brand-action/10 focus:border-brand-action outline-none transition-all font-medium">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-sm font-bold text-brand-text mb-2 uppercase tracking-wider">Địa chỉ nhận hàng</label>
                                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-5 py-4 rounded-2xl bg-brand-surface border border-brand-border/50 focus:ring-4 focus:ring-brand-action/10 focus:border-brand-action outline-none transition-all font-medium">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-8 border-t border-brand-border/10">
                                <h3 class="text-xl font-serif font-bold text-brand-primary mb-6 flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-brand-surface text-brand-action flex items-center justify-center text-sm">02</span>
                                    Bảo mật tài khoản
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-brand-text mb-2 uppercase tracking-wider">Mật khẩu mới</label>
                                        <input type="password" name="password" placeholder="Để trống nếu không đổi" class="w-full px-5 py-4 rounded-2xl bg-brand-surface border border-brand-border/50 focus:ring-4 focus:ring-brand-action/10 focus:border-brand-action outline-none transition-all font-medium">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-brand-text mb-2 uppercase tracking-wider">Xác nhận mật khẩu</label>
                                        <input type="password" name="password_confirmation" placeholder="Để trống nếu không đổi" class="w-full px-5 py-4 rounded-2xl bg-brand-surface border border-brand-border/50 focus:ring-4 focus:ring-brand-action/10 focus:border-brand-action outline-none transition-all font-medium">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-8 py-6 bg-brand-surface/50 border-t border-brand-border/30 flex justify-end">
                            <button type="submit" class="px-12 py-4 btn-premium text-white font-black uppercase tracking-widest rounded-2xl transition-all active:scale-95">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
