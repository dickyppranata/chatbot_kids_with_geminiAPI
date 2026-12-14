@extends('layouts.app')

@section('title', 'Profil Saya - EDUKIDS')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Page Header -->
        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-primary text-white rounded-[12px] flex items-center justify-center text-2xl font-headline font-extrabold shrink-0">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="font-headline font-bold text-2xl text-text-primary">
                        Pengaturan Profil
                    </h1>
                    <p class="text-sm text-text-secondary mt-0.5">
                        Kelola informasi akun dan kata sandi belajarmu di sini.
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 rounded-[8px] bg-primary-soft text-on-primary-soft text-xs font-semibold capitalize self-start sm:self-center">
                Peran: {{ $user->role ?? 'anak' }}
            </span>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div role="status" class="px-4 py-3 rounded-[10px] bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2">
                <i class="bi bi-check-circle-fill shrink-0" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="px-4 py-3 rounded-[10px] bg-accent-warm-soft text-on-accent-warm-soft text-sm font-medium flex items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill shrink-0" aria-hidden="true"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            <!-- 1. Edit Profile Form -->
            <section class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-border-default">
                    <i class="bi bi-person-gear text-primary text-lg" aria-hidden="true"></i>
                    <h2 class="font-headline font-bold text-lg text-text-primary">Informasi Pengguna</h2>
                </div>

                <form action="/profile" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-semibold text-text-primary">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('name') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary focus:border-primary transition-colors">
                        @error('name')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-text-primary">Alamat Email</label>
                        <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('email') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary focus:border-primary transition-colors">
                        @error('email')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors flex items-center justify-center gap-2">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </form>
            </section>

            <!-- 2. Change Password Form -->
            <section class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-border-default">
                    <i class="bi bi-shield-lock text-primary text-lg" aria-hidden="true"></i>
                    <h2 class="font-headline font-bold text-lg text-text-primary">Ubah Kata Sandi</h2>
                </div>

                <form action="/profile/password" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1.5">
                        <label for="current_password" class="block text-sm font-semibold text-text-primary">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" required
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('current_password') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary focus:border-primary transition-colors">
                        @error('current_password')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-semibold text-text-primary">Kata Sandi Baru</label>
                        <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter"
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border {{ $errors->has('password') ? 'border-red-500' : 'border-border-strong' }} rounded-[8px] text-sm text-text-primary focus:border-primary transition-colors">
                        @error('password')
                            <p class="text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-semibold text-text-primary">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-bg-canvas border border-border-strong rounded-[8px] text-sm text-text-primary focus:border-primary transition-colors">
                    </div>

                    <button type="submit"
                        class="w-full min-h-[44px] px-4 py-2.5 rounded-[10px] bg-admin-rail hover:bg-slate-800 text-white font-headline font-bold text-sm transition-colors flex items-center justify-center gap-2">
                        <i class="bi bi-key" aria-hidden="true"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection
