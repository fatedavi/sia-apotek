@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="flex flex-col gap-1">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1 font-body text-body-sm text-neutral-600">
                <a href="#" class="hover:text-primary-dark">Beranda</a><span aria-hidden="true">/</span>
                <a href="{{ route('pengaturan') }}" class="hover:text-primary-dark">Pengaturan</a><span aria-hidden="true">/</span>
                <span class="text-neutral-900 font-medium">Log Aktivitas</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-neutral-900">Log Aktivitas</h1>
            
            <p class="font-body text-body-md text-neutral-600">Jejak audit hanya baca: event, subject_type, subject_id, old_values, new_values, logged_at.</p>
        </div>
        <button type="button" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded border border-outline bg-surface text-neutral-900 font-label text-label-sm hover:bg-background">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span><span>Ekspor CSV</span>
        </button>
    </div>

    <section class="bg-surface border border-outline rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)]">
        <form class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" onsubmit="return false;">
            @csrf
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">user_id — Pengguna</span>
                <select id="activity_logs--user_id" name="user_id" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
                    <option value="">Semua Pengguna</option>
                    <option value="1" selected>1 — apt. Rina Kusuma</option>
                    <option value="2">2 — Dewi Lestari (Kasir)</option>
                    <option value="3">3 — Hendra Wijaya (Gudang)</option>
                </select>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">event — Jenis Aksi</span>
                <input id="activity_logs--event" name="event" type="text" placeholder="mis. updated" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">subject_type — Objek/Modul</span>
                <input id="activity_logs--subject_type" name="subject_type" type="text" placeholder="product_prices" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">subject_id</span>
                <input id="activity_logs--subject_id" name="subject_id" type="number" placeholder="mis. 42" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">from</span>
                <input id="activity_logs--from" name="from" type="date" value="2026-12-01" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-neutral-900">to</span>
                <input id="activity_logs--to" name="to" type="date" value="2026-12-15" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md tabular-nums">
            </label>
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-8 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] overflow-hidden">
            <div class="px-4 py-3 border-b border-outline flex items-center justify-between">
                <h2 class="font-title text-title-lg text-neutral-900">Riwayat Aktivitas</h2>
                <span class="font-body text-body-sm text-neutral-600 tabular-nums">Menampilkan 3 dari 148 entri</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-background border-b border-outline">
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">logged_at</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">user_id</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">event</th>
                        <th class="px-3 py-3 font-label text-label-sm text-neutral-600 uppercase">subject_type / subject_id</th>
                        <th class="px-4 py-3 font-label text-label-sm text-neutral-600 uppercase text-right">old_values / new_values</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                    <tr class="bg-primary-soft">
                        <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums whitespace-nowrap">2026-12-15T10:00:00+07:00</td>
                        <td class="px-3 py-3 font-label text-label-sm text-neutral-900">1</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">updated</span></td>
                        <td class="px-3 py-3 font-body text-body-md text-neutral-900">product_prices / 42 <span class="block font-body text-body-sm text-neutral-600">Harga produk</span></td>
                        <td class="px-4 py-3 font-body text-body-sm text-neutral-600 text-right">Lihat detail →</td>
                    </tr>
                    <tr class="hover:bg-background">
                        <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums whitespace-nowrap">2026-12-14T09:30:00+07:00</td>
                        <td class="px-3 py-3 font-label text-label-sm text-neutral-900">2</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-success-soft text-on-success-soft font-label text-label-sm">created</span></td>
                        <td class="px-3 py-3 font-body text-body-md text-neutral-900">branches / 3 <span class="block font-body text-body-sm text-neutral-600">Cabang</span></td>
                        <td class="px-4 py-3 font-body text-body-sm text-neutral-600 text-right">Lihat detail →</td>
                    </tr>
                    <tr class="hover:bg-background">
                        <td class="px-3 py-3 font-body text-body-sm text-neutral-900 tabular-nums whitespace-nowrap">2026-12-13T16:05:00+07:00</td>
                        <td class="px-3 py-3 font-label text-label-sm text-neutral-900">1</td>
                        <td class="px-3 py-3"><span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-danger-soft text-on-danger-soft font-label text-label-sm">deleted</span></td>
                        <td class="px-3 py-3 font-body text-body-md text-neutral-900">users / 7 <span class="block font-body text-body-sm text-neutral-600">Pengguna</span></td>
                        <td class="px-4 py-3 font-body text-body-sm text-neutral-600 text-right">Lihat detail →</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-outline flex items-center justify-between">
                <span class="font-body text-body-sm text-neutral-600">Halaman 1 dari 25</span>
                <div class="flex items-center gap-1">
                    <button type="button" class="inline-flex items-center justify-center h-8 px-3 rounded border border-outline bg-surface font-label text-label-sm text-neutral-600">Sebelumnya</button>
                    <button type="button" class="inline-flex items-center justify-center h-8 px-3 rounded border border-outline bg-surface font-label text-label-sm text-neutral-900">Berikutnya</button>
                </div>
            </div>
        </section>

        <aside class="lg:col-span-4 bg-surface border border-outline rounded-md shadow-[0_1px_2px_rgba(15,23,42,0.06)] flex flex-col">
            <div class="px-4 py-3 border-b border-outline flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-title text-title-lg text-neutral-900">Detail Perubahan</h2>
                    <p class="font-body text-body-sm text-neutral-600">old_values vs new_values</p>
                </div>
                <span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-sm">updated</span>
            </div>
            <div class="p-4 flex flex-col gap-4">
                <div class="p-3 rounded bg-background border border-outline grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div><p class="font-body text-body-sm text-neutral-600">user_id</p><p class="font-label text-label-sm text-neutral-900">1 — apt. Rina Kusuma</p></div>
                    <div><p class="font-body text-body-sm text-neutral-600">logged_at</p><p class="font-label text-label-sm text-neutral-900 tabular-nums">2026-12-15T10:00:00+07:00</p></div>
                    <div class="col-span-2"><p class="font-body text-body-sm text-neutral-600">subject</p><p class="font-label text-label-sm text-neutral-900">product_prices / 42</p></div>
                </div>
                <div class="border border-outline rounded p-3 flex flex-col gap-2">
                    <p class="font-label text-label-sm text-neutral-900">price</p>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="p-2 rounded bg-danger-soft"><span class="block font-body text-body-sm text-on-danger-soft">old_values</span><span class="font-label text-label-sm text-on-danger-soft line-through tabular-nums">"270000.00"</span></div>
                        <div class="p-2 rounded bg-success-soft"><span class="block font-body text-body-sm text-on-success-soft">new_values</span><span class="font-label text-label-sm text-on-success-soft tabular-nums">"285000.00"</span></div>
                    </div>
                </div>
                <p class="font-body text-body-sm text-neutral-600 pt-3 border-t border-outline">Di luar API v1: alamat IP tidak ada di ActivityLog. Riwayat harga memakai subject_type=product_prices.</p>
            </div>
        </aside>
    </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /activity-logs (hanya baca)</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">1 — apt. Rina Kusuma</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">user_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.user_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">mis. updated</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">event</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.event</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">product_prices</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">subject_type</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.subject_type</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">mis. 42</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">subject_id</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.subject_id</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-01</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">from</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.from</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">2026-12-15</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">to</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">activity_logs.to</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Filter: user_id, event, subject_type, subject_id, from, to. Respons: logged_at, old_values, new_values. Riwayat harga memakai subject_type=product_prices.</p><p class="font-body text-body-sm text-neutral-600 mt-2">GET /activity-logs — filter: user_id, event, subject_type, subject_id, from, to. Respons: logged_at, old_values, new_values.</p></section>
@endsection
