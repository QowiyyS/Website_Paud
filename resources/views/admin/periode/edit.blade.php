@extends('layouts.panel')

@section('title', 'Ubah Periode | KB-TK Haqqul Yaqin')
@section('page-title', 'Ubah Periode Rapor')

@section('panel-content')

    <form action="{{ route('admin.periode.update', $periode->id_periode) }}" method="POST" class="mx-auto max-w-xl">
        @csrf
        @method('PUT')

        <div class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm ring-1 ring-orange-200/80">
            <h2 class="text-lg font-black text-blue-950 mb-1">Perbarui Periode Penilaian</h2>
            <p class="text-xs text-slate-500 mb-6">Ubah data tahapan atau tahun ajaran.</p>

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-xs font-bold text-red-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-5">
                <div>
                    <label for="nama_periode" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nama Tahapan / Periode <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_periode" id="nama_periode" value="{{ old('nama_periode', $periode->nama_periode) }}" required maxlength="100"
                           placeholder="Contoh: Triwulan 1, Semester Ganjil, dll."
                           class="w-full rounded-xl border border-orange-200 bg-orange-50/30 px-4 py-3 text-sm font-semibold text-blue-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>

                <div>
                    <label for="tahun_ajaran" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', $periode->tahun_ajaran) }}" required maxlength="50"
                           placeholder="Contoh: 2026/2027"
                           class="w-full rounded-xl border border-orange-200 bg-orange-50/30 px-4 py-3 text-sm font-semibold text-blue-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-300">
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between border-t border-orange-100 pt-6">
                <a href="{{ route('admin.periode.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="rounded-xl bg-orange-500 px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition cursor-pointer">
                    Perbarui Periode
                </button>
            </div>
        </div>
    </form>

@endsection
