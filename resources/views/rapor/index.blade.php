@extends('layouts.panel')

@section('title', 'Rapor Triwulan | PAUD Haqqul Yaqin')
@section('page-title', 'Rapor Triwulan')

@section('panel-content')

    @if(session('success'))
        <div class="mb-4 flex items-center gap-2.5 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm">
            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                {{ $user->isAdmin() ? 'Pengesahan rapor' : 'Catatan perkembangan' }}
            </h2>
            <p class="max-w-xl text-sm text-slate-500">
                {{ $user->isAdmin()
                    ? 'Periksa narasi lalu sahkan agar wali murid dapat melihat rapor.'
                    : 'Susun narasi, simpan draf, atau ajukan ke Kepala Sekolah.' }}
            </p>
        </div>
        <a href="{{ route('rapor.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-center text-xs font-semibold text-white hover:bg-slate-800">
            Buat Rapor Baru
        </a>
    </div>

    <form action="{{ route('rapor.index') }}" method="GET" class="mt-5 flex flex-wrap items-center gap-2">
        <select name="periode" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            <option value="">Semua triwulan</option>
            @foreach($periodes as $p)
                <option value="{{ $p->id_periode }}" {{ $periodeId == $p->id_periode ? 'selected' : '' }}>
                    {{ $p->nama_periode }} ({{ $p->tahun_ajaran }})
                </option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-orange-400 focus:outline-none">
            <option value="">Semua status</option>
            <option value="draf" {{ $status == 'draf' ? 'selected' : '' }}>Draf</option>
            <option value="diajukan" {{ $status == 'diajukan' ? 'selected' : '' }}>Menunggu kepsek</option>
            <option value="perlu_revisi" {{ $status == 'perlu_revisi' ? 'selected' : '' }}>Perlu revisi</option>
            <option value="diterbitkan" {{ $status == 'diterbitkan' ? 'selected' : '' }}>Diterbitkan</option>
        </select>
        @if($periodeId || $status)
            <a href="{{ route('rapor.index') }}" class="text-sm text-red-600 hover:underline">Reset</a>
        @endif
        <span class="ml-auto text-xs text-slate-500">{{ $rapors->total() }} dokumen</span>
    </form>

    <div class="mt-4 overflow-hidden rounded-xl border border-orange-100 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-orange-100 bg-orange-50/40 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Siswa</th>
                        <th class="px-4 py-3 font-semibold">Periode</th>
                        <th class="px-4 py-3 font-semibold">Pendidik</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @forelse($rapors as $r)
                        @php
                            $dibuatAt = $r->dibuat_pada
                                ? \Carbon\Carbon::parse($r->dibuat_pada)->locale('id')
                                : null;

                            $statusTimestamp = match ($r->status_rapor) {
                                'diterbitkan' => $r->diterbitkan_pada ?: $r->dibuat_pada,
                                'diajukan' => $r->diajukan_pada ?: $r->dibuat_pada,
                                default => $r->dibuat_pada,
                            };

                            $statusAt = $statusTimestamp
                                ? \Carbon\Carbon::parse($statusTimestamp)->locale('id')
                                : null;

                            $waktuRelatif = '-';
                            if ($statusAt) {
                                $diffDetik = $statusAt->diffInSeconds(now(), false);
                                if ($diffDetik < 60 && $diffDetik >= 0) {
                                    $waktuRelatif = 'Baru saja';
                                } elseif ($statusAt->isToday()) {
                                    $waktuRelatif = $statusAt->diffForHumans();
                                } elseif ($statusAt->isYesterday()) {
                                    $waktuRelatif = 'Kemarin, ' . $statusAt->format('H:i');
                                } elseif ($statusAt->diffInDays(now()) < 7) {
                                    $waktuRelatif = $statusAt->diffForHumans();
                                } else {
                                    $waktuRelatif = $statusAt->translatedFormat('j M Y');
                                }
                            }
                        @endphp
                        <tr class="hover:bg-orange-50/30">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $r->anak->nama_anak }}</p>
                                <p class="text-xs text-slate-500">{{ $r->anak->nis }} · {{ $r->anak->kelompok }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                {{ $r->periode->nama_periode }}
                                <span class="block text-slate-400">{{ $r->periode->tahun_ajaran }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                {{ $r->pembuat->nama_lengkap ?? '-' }}
                                <span class="block text-slate-400">{{ $dibuatAt ? $dibuatAt->translatedFormat('j M Y, H:i') : '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($r->status_rapor === 'diterbitkan')
                                    <span class="font-semibold text-emerald-700">Diterbitkan</span>
                                @elseif($r->status_rapor === 'diajukan')
                                    <span class="font-semibold text-blue-700">Menunggu</span>
                                @elseif($r->status_rapor === 'perlu_revisi')
                                    <span class="font-semibold text-amber-700">Revisi</span>
                                @else
                                    <span class="text-slate-500">Draf</span>
                                @endif
                                <span class="block text-[11px] text-slate-400" title="{{ $statusAt ? $statusAt->translatedFormat('l, j F Y H:i') . ' WIB' : '' }}">
                                    {{ $waktuRelatif }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('rapor.edit', $r->id_rapor) }}" class="text-xs font-semibold text-blue-700 hover:underline">Ubah</a>
                                    <a href="{{ route('rapor.show', $r->id_rapor) }}" class="text-xs font-semibold text-slate-600 hover:underline">Lihat</a>
                                    @if($user->isAdmin() || $r->status_rapor !== 'diterbitkan')
                                        <form action="{{ route('rapor.destroy', $r->id_rapor) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus rapor {{ addslashes($r->anak->nama_anak) }} ({{ addslashes($r->periode->nama_periode) }})? Data akan terhapus permanen dari database.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400">Belum ada rapor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rapors->hasPages())
            <div class="border-t border-orange-100 px-4 py-3">{{ $rapors->links() }}</div>
        @endif
    </div>

@endsection
