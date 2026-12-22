@extends('layouts.panel')
@section('title', 'Input Rapor Baru | KB-TK Haqqul Yaqin')
@section('page-title', 'Input Rapor Baru')
@section('page-subtitle', 'Isi rapor sesuai perkembangan setiap anak')

@section('panel-content')
<div class="mx-auto max-w-5xl">
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-bold">Form belum dapat disimpan:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="rapor-form" action="{{ route('rapor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- IDENTITAS ANAK & PERIODE -->
        <section class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
            <p class="text-xs font-black uppercase text-orange-600">Identitas</p>
            <h2 class="mt-1 text-lg font-black text-blue-950">Anak didik dan periode</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-xs font-black uppercase text-orange-600">Pilih Anak Didik</label>
                    <select name="id_anak" required class="w-full rounded-xl border-2 border-orange-200 p-3 text-xs font-bold">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($anaks as $anak)
                            <option value="{{ $anak->id_anak }}" {{ old('id_anak', $selectedAnak) == $anak->id_anak ? 'selected' : '' }}>
                                {{ $anak->nama_anak }} (NIS: {{ $anak->nis }} - {{ $anak->kelompok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-xs font-black uppercase text-orange-600">Periode Triwulan</label>
                    <select name="id_periode" required class="w-full rounded-xl border-2 border-orange-200 p-3 text-xs font-bold">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($periodes as $p)
                            <option value="{{ $p->id_periode }}" {{ old('id_periode') == $p->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }} (T.A {{ $p->tahun_ajaran }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <!-- BAGIAN-BAGIAN RAPOR (SAMA DENGAN EDIT) -->
        @include('rapor._form-sections', ['mode' => 'create', 'rapor' => null])

        <!-- TOMBOL AKSI -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
            <a href="{{ route('rapor.index') }}" class="rounded-xl px-5 py-3 text-xs font-bold text-slate-500 hover:text-slate-800 transition">Batal</a>
            <div class="flex flex-wrap justify-end gap-3">
                <button type="submit" name="aksi" value="draf" class="rounded-xl bg-slate-100 px-5 py-3 text-xs font-black text-slate-700 hover:bg-slate-200 transition cursor-pointer">
                    Simpan Draf
                </button>
                @if(!auth()->user()->isAdmin())
                    <button type="submit" name="aksi" value="ajukan" class="rounded-xl bg-emerald-600 px-5 py-3 text-xs font-black text-white hover:bg-emerald-700 transition cursor-pointer">
                        Ajukan ke Kepala Sekolah
                    </button>
                @endif
                @if(auth()->user()->isAdmin())
                    <button type="submit" name="aksi" value="terbitkan" class="rounded-xl bg-emerald-600 px-5 py-3 text-xs font-black text-white hover:bg-emerald-700 transition cursor-pointer">
                        Terbitkan Langsung
                    </button>
                @endif
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    @include('rapor._form-scripts')
@endpush
