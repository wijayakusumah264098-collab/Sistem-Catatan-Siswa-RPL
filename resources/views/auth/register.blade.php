@extends('layouts.app')

@section('title', 'Daftar Akun - DevLog')

@section('content')
<div class="flex-grow flex min-h-screen">
    <!-- Left Column (Branding & Features) -->
    <div class="hidden md:flex md:w-1/2 bg-slate-950 relative overflow-hidden flex-col justify-between p-12 text-white">
        <!-- Tech/Network Background Pattern Overlay -->
        <div class="absolute inset-0 bg-cover bg-center mix-blend-overlay opacity-30" style="background-image: url('https://images.unsplash.com/photo-1600132806370-bf17e65e942f?q=80&w=1200&auto=format&fit=crop');"></div>
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-950/90 via-slate-950/95 to-slate-950/80"></div>
        
        <!-- Logo (Top Left) -->
        <div class="relative z-10 flex items-center gap-3">
            <div class="bg-blue-600 p-2 rounded-lg text-white flex items-center justify-center shadow-md">
                <i data-lucide="terminal" class="w-6 h-6"></i>
            </div>
            <span class="font-outfit font-bold text-xl tracking-tight">DevLog</span>
        </div>

        <!-- Middle Content Card (Glassmorphism) -->
        <div class="relative z-10 my-auto max-w-lg bg-white/5 backdrop-blur-md rounded-2xl p-8 border border-white/10 shadow-2xl">
            <span class="text-xs uppercase tracking-widest text-blue-400 font-bold font-outfit mb-3 block">Platform Dokumentasi</span>
            <h1 class="font-outfit font-extrabold text-3xl md:text-4xl leading-tight mb-8">
                Membangun Masa Depan, Baris demi Baris.
            </h1>

            <div class="space-y-6">
                <!-- Feature 1 -->
                <div class="flex gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                        <i data-lucide="code" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-outfit font-semibold text-lg">Pelacakan Proyek Real-time</h3>
                        <p class="text-slate-400 text-sm mt-1 leading-relaxed">
                            Dokumentasikan setiap milestone dan bug dengan presisi tinggi menggunakan sistem logging terintegrasi.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="flex gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-outfit font-semibold text-lg">Standar Industri</h3>
                        <p class="text-slate-400 text-sm mt-1 leading-relaxed">
                            Biasakan diri dengan alur kerja profesional melalui pelaporan yang terstruktur dan sistematis.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="relative z-10 text-slate-500 text-xs font-medium">
            <!-- Decorative space -->
        </div>
    </div>

    <!-- Right Column (Register Form) -->
    <div class="w-full md:w-1/2 bg-white flex flex-col justify-between p-8 md:p-12 lg:p-20 min-h-screen">
        <div></div> <!-- Spacer -->

        <!-- Form Container -->
        <div class="max-w-md w-full mx-auto">
            <h2 class="text-3xl font-bold font-outfit text-slate-900 tracking-tight mb-2">Buat Akun Baru</h2>
            <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                Daftar ke portal student untuk mulai mencatat proyek Anda.
            </p>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded text-sm text-red-600">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Full Name Input -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Nama Lengkap</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="Nama Lengkap Anda">
                    </div>
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Alamat Email</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="nama@student.univ.ac.id">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kata Sandi</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="block w-full pl-11 pr-12 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i id="eye-icon" data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Password Confirmation Input -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Konfirmasi Kata Sandi</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="block w-full pl-11 pr-12 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-confirm')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i id="eye-icon-confirm" data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="flex items-center pt-2">
                    <input type="checkbox" id="terms" required class="w-4.5 h-4.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900 focus:ring-offset-0">
                    <label for="terms" class="ml-2.5 text-xs text-slate-500 font-medium cursor-pointer select-none">
                        Saya menyetujui <a href="#" class="text-blue-600 hover:underline">Syarat & Ketentuan</a> yang berlaku.
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-slate-950 hover:bg-slate-900 text-white font-semibold py-3.5 px-4 rounded-lg flex items-center justify-center gap-2 group transition-all text-sm mt-6">
                    <span>Daftar</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                </button>
            </form>

            <!-- Login Link -->
            <div class="text-center mt-8 text-sm text-slate-500">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk disini</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-[10px] tracking-widest text-slate-400 font-bold uppercase mt-8 font-outfit">
            Sistem Integrasi Akademik &copy; 2026
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePasswordVisibility(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            eyeIcon.setAttribute('data-lucide', 'eye');
        }
        lucide.createIcons();
    }
</script>
@endsection
