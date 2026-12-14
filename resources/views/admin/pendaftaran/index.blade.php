@extends('layouts.panel')

@section('title', 'Pendaftaran Masuk | Panel Admin')
@section('page-title', 'Pendaftaran Siswa Baru (PPDB)')

@section('panel-content')

    <!-- RINGKASAN PENDAFTARAN -->
    <div class="mb-6 grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-wider text-slate-500">Total Pendaftar</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $stats['total'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Seluruh formulir masuk</p>
        </div>
        <div class="rounded-2xl border border-amber-300 bg-amber-50/60 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Menunggu</p>
            <p class="mt-2 text-3xl font-black text-amber-900">{{ $stats['menunggu'] }}</p>
            <p class="mt-1 text-xs text-amber-700/70">Perlu diverifikasi</p>
        </div>
        <div class="rounded-2xl border border-emerald-300 bg-emerald-50/60 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Diterima</p>
            <p class="mt-2 text-3xl font-black text-emerald-900">{{ $stats['diterima'] }}</p>
            <p class="mt-1 text-xs text-emerald-700/70">Pendaftar diterima</p>
        </div>
        <div class="rounded-2xl border border-rose-300 bg-rose-50/60 p-5 shadow-sm">
            <p class="text-[10px] font-black uppercase tracking-wider text-rose-700">Ditolak</p>
            <p class="mt-2 text-3xl font-black text-rose-900">{{ $stats['ditolak'] }}</p>
            <p class="mt-1 text-xs text-rose-700/70">Pendaftar ditolak</p>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES / ERROR -->
    @if(session('success'))
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-bold text-emerald-800 shadow-sm">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-xs font-bold text-red-800 shadow-sm">
            ✕ {{ session('error') }}
        </div>
    @endif

    <!-- FILTER & PENCARIAN -->
    <div class="mb-6 rounded-3xl border border-orange-200/80 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-sm font-black text-blue-950">Cari dan filter pendaftaran</h3>
            <p class="mt-1 text-xs text-slate-500">Gunakan kata kunci atau status untuk menemukan formulir.</p>
        </div>
        <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end sm:gap-4">
            <!-- PENCARIAN -->
            <div class="w-full sm:min-w-[220px] sm:flex-1">
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Cari Nama / No. Registrasi / No. HP</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                       class="w-full rounded-xl border border-orange-200 bg-orange-50/20 px-3.5 py-2 text-xs font-semibold text-blue-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>

            <!-- FILTER STATUS -->
            <div class="w-full sm:w-52">
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Status Verifikasi</label>
                <select name="status" class="w-full rounded-xl border border-orange-200 bg-orange-50/20 px-3.5 py-2 text-xs font-semibold text-blue-950 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- AKSI FILTER -->
            <div class="flex w-full gap-2 sm:w-auto">
                <button type="submit" class="flex-1 rounded-xl bg-orange-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-orange-600 sm:flex-none">
                    Terapkan
                </button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="flex items-center justify-center rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-100">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- TABEL DATA PENDAFTARAN -->
    <div class="overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-orange-100 bg-orange-50/40 px-4 py-4 sm:px-6">
            <h3 class="text-sm font-black text-blue-950">Daftar Formulir Pendaftaran</h3>
            <span class="text-xs text-slate-500">Ditemukan <strong>{{ $pendaftaranList->total() }}</strong> berkas</span>
        </div>

        @if($pendaftaranList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-xs">
                    <thead class="border-b border-orange-100 bg-white text-[10px] font-black uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">No. Registrasi</th>
                            <th class="px-5 py-3">Nama Calon Siswa</th>
                                                        <th class="px-5 py-3">Orang Tua / Kontak</th>
                            <th class="px-5 py-3">Tgl Daftar</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-orange-100/70">
                        @foreach($pendaftaranList as $item)
                            <tr class="hover:bg-orange-50/30 transition">
                                <td class="px-5 py-3.5 font-mono font-bold text-blue-950">
                                    {{ $item->nomor_registrasi }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-blue-950">{{ $item->nama_lengkap }}</p>
                                    <p class="text-[11px] text-slate-500">
                                        {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} · {{ $item->tanggal_lahir ? (int) $item->tanggal_lahir->diffInYears(now()) . ' Tahun' : '-' }}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-800">{{ $item->nama_wali_utama }}</p>
                                    @if($item->kontak_utama && $item->kontak_utama !== '-')
                                        <a href="https://wa.me/{{ $item->kontak_utama }}" target="_blank" class="font-mono text-emerald-700 hover:underline">
                                            +{{ $item->kontak_utama }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-500">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold {{ $item->status_badge_class }}">
                                        {{ $item->status_label }}
                                    </span>
                                    @if($item->id_anak)
                                        <span class="block mt-1 text-[9px] font-bold text-emerald-700">✓ Siswa Aktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.pendaftaran.show', $item->id_pendaftaran) }}"
                                       class="inline-flex items-center gap-1 rounded-xl bg-orange-500 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                                        <span>Detail</span>
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-orange-100 p-4">
                {{ $pendaftaranList->links() }}
            </div>
        @else
            <div class="p-12 text-center text-slate-500">
                <p class="text-3xl mb-2">📂</p>
                <p class="font-bold text-sm text-blue-950">Belum ada formulir pendaftaran.</p>
                <p class="text-xs text-slate-400 mt-1">Pendaftaran online yang diisi oleh calon wali murid akan muncul di halaman ini.</p>
            </div>
        @endif
    </div>

@endsection
