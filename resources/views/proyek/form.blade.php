@extends('layouts.app')

@section('title', ($mode === 'edit' ? 'Edit Proyek' : 'Tambah Proyek') . ' - DevLog')

@section('content')
<div class="flex-grow min-h-screen bg-gradient-to-tr from-slate-100 via-blue-50 to-emerald-50 flex items-center justify-center p-6 md:p-12">
    <!-- Form Card Container -->
    <div class="max-w-4xl w-full bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-white">
            <div>
                <h1 class="text-2xl font-extrabold font-outfit text-slate-950">Detail Proyek</h1>
                <p class="text-slate-500 text-xs mt-1">Lengkapi informasi proyek logbook Anda dengan teliti.</p>
            </div>
            <div>
                @if ($mode === 'edit')
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200 uppercase tracking-widest font-outfit">Mode Edit</span>
                @else
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 uppercase tracking-widest font-outfit">Tambah Baru</span>
                @endif
            </div>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mx-8 mt-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-xl text-sm text-red-600 shadow-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Body -->
        <form action="{{ $mode === 'edit' ? route('proyek.update', $proyek->id) : route('proyek.store') }}" method="POST" class="p-8">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Nama Proyek -->
                    <div>
                        <label for="nama_proyek" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Nama Proyek</label>
                        <input type="text" name="nama_proyek" id="nama_proyek" required
                            value="{{ old('nama_proyek', $proyek->nama_proyek) }}"
                            class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="Contoh: E-Commerce Mobile App">
                    </div>

                    <!-- Teknologi -->
                    <div>
                        <label for="teknologi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Teknologi</label>
                        <input type="text" name="teknologi" id="teknologi" required
                            value="{{ old('teknologi', $proyek->teknologi) }}"
                            class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all"
                            placeholder="React, Tailwind, Node.js">
                    </div>

                    <!-- Jenis Proyek -->
                    <div>
                        <label for="jenis_proyek" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Jenis Proyek</label>
                        <div class="relative">
                            <select name="jenis_proyek" id="jenis_proyek" required
                                class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm appearance-none bg-white transition-all">
                                <option value="" disabled {{ !old('jenis_proyek', $proyek->jenis_proyek) ? 'selected' : '' }}>Pilih Jenis Proyek</option>
                                <option value="Web" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'Web' ? 'selected' : '' }}>Web</option>
                                <option value="Mobile Dev" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'Mobile Dev' ? 'selected' : '' }}>Mobile Dev</option>
                                <option value="Embedded Systems" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'Embedded Systems' ? 'selected' : '' }}>Embedded Systems</option>
                                <option value="UI/UX Design" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                                <option value="Data Science" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'Data Science' ? 'selected' : '' }}>Data Science</option>
                                <option value="Artificial Intelligence" {{ old('jenis_proyek', $proyek->jenis_proyek) === 'Artificial Intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4.5 h-4.5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Status Proyek -->
                    <div>
                        <label for="status_proyek" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Status</label>
                        <div class="relative">
                            <select name="status_proyek" id="status_proyek" required
                                class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm appearance-none bg-white transition-all">
                                <option value="Perencanaan" {{ old('status_proyek', $proyek->status_proyek) === 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                                <option value="Proses" {{ old('status_proyek', $proyek->status_proyek) === 'Proses' ? 'selected' : '' }}>Proses</option>
                                <option value="Revisi" {{ old('status_proyek', $proyek->status_proyek) === 'Revisi' ? 'selected' : '' }}>Revisi</option>
                                <option value="Selesai" {{ old('status_proyek', $proyek->status_proyek) === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4.5 h-4.5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="flex flex-col justify-between space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Tanggal Mulai -->
                        <div>
                            <label for="tanggal_mulai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                                value="{{ old('tanggal_mulai', $proyek->tanggal_mulai ? $proyek->tanggal_mulai->format('Y-m-d') : '') }}"
                                class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all">
                        </div>

                        <!-- Tanggal Selesai -->
                        <div>
                            <label for="tanggal_selesai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                                value="{{ old('tanggal_selesai', $proyek->tanggal_selesai ? $proyek->tanggal_selesai->format('Y-m-d') : '') }}"
                                class="block w-full px-4 py-3 border border-slate-200 rounded-lg text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all">
                        </div>
                    </div>

                    <!-- Deskripsi Proyek -->
                    <div class="flex-grow flex flex-col">
                        <label for="deskripsi" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2 font-outfit">Deskripsi Proyek</label>
                        <textarea name="deskripsi" id="deskripsi"
                            class="block w-full flex-grow min-h-[145px] px-4 py-3 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-sm transition-all resize-none"
                            placeholder="Jelaskan detail lingkup pekerjaan dan tujuan proyek ini...">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end items-center gap-4">
                <a href="{{ route('dashboard') }}" class="px-6 py-2.5 border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-all font-outfit">
                    Batal
                </a>
                <button type="submit" class="bg-[#006097] hover:bg-sky-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center gap-2 shadow-md transition-all text-sm font-outfit">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
