@extends('layouts.app')

@section('title', 'Modal Buka & Tutup Shift')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/modal-buka-tutup-shift.html. Tidak terhubung ke API/database. --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <!-- Modal 1: Buka Shift (5 columns) -->
    <section role="dialog" aria-labelledby="buka-shift-title" class="lg:col-span-5 bg-surface border border-outline rounded-lg p-4 sm:p-6 shadow-[0_10px_30px_rgba(15,23,42,0.15)] flex flex-col gap-4">
      <header class="flex items-start justify-between gap-3 pb-3 border-b border-outline">
        <div>
          <h1 id="buka-shift-title" data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Buka Shift</h1><div class="mt-3 mb-4 p-3 rounded-md border border-warning bg-warning-soft"><p class="font-label text-label-sm">Di luar API v1 — tidak memiliki endpoint di api_contract_v1.md</p></div>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Kasir: Dewi Lestari • Cabang Pusat</p>
        </div>
        <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Tutup modal Buka Shift" class="w-9 h-9 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </a>
      </header>

      <form class="flex flex-col gap-4" onsubmit="return false;">
        @csrf
        <label class="flex flex-col gap-1">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Modal Kas Awal (Rp) <span class="text-danger dark:text-on-danger-soft">*</span></span>
          <input id="shifts--opening_cash_amount" name="opening_cash_amount" type="text" inputmode="numeric" value="500.000" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 text-right tabular-nums focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
          <span data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Hitung uang tunai di laci kasir sebelum memulai shift.</span>
        </label>

        <label class="flex flex-col gap-1">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Catatan</span>
          <textarea id="shifts--notes--r1" name="notes" rows="3" placeholder="Contoh: Uang kembalian pecahan Rp 5.000 dan Rp 10.000 lengkap" class="p-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none"></textarea>
        </label>

        <footer class="pt-3 border-t border-outline flex items-center justify-end gap-3">
          <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
            <span data-design-text-token="label-lg">Batal</span>
          </a>
          <a role="button" href="#" onclick="return false;" type="submit" class="inline-flex items-center justify-center h-10 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span data-design-text-token="label-lg">Buka Shift</span>
          </a>
        </footer>
      </form>
    </section>

    <!-- Modal 2: Tutup Shift (7 columns) -->
    <section role="dialog" aria-labelledby="tutup-shift-title" class="lg:col-span-7 bg-surface border border-outline rounded-lg p-4 sm:p-6 shadow-[0_10px_30px_rgba(15,23,42,0.15)] flex flex-col gap-4">
      <header class="flex items-start justify-between gap-3 pb-3 border-b border-outline">
        <div>
          <h2 id="tutup-shift-title" data-design-text-token="headline-md" class="font-headline text-headline-md text-neutral-900">Tutup Shift</h2>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600">Rekonsiliasi kas akhir shift • 03 Des 2026 (08:00 – 15:00)</p>
        </div>
        <a role="button" href="{{ route('dashboard.shell') }}" aria-label="Tutup modal Tutup Shift" class="w-9 h-9 rounded flex items-center justify-center text-neutral-600 hover:bg-background">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </a>
      </header>

      <!-- Summary Table -->
      <div class="border border-outline rounded-md overflow-hidden">
        <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
          <tbody class="divide-y divide-outline">
            <tr>
              <td class="px-4 py-2 font-body text-body-md text-neutral-600">Kas Awal</td>
              <td class="px-4 py-2 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 500.000</td>
            </tr>
            <tr>
              <td class="px-4 py-2 font-body text-body-md text-neutral-600">Penjualan Tunai</td>
              <td class="px-4 py-2 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 5.420.000</td>
            </tr>
            <tr class="bg-background">
              <td class="px-4 py-2 font-label text-label-sm text-neutral-900">Penjualan Non-Tunai (QRIS)</td>
              <td class="px-4 py-2 font-body text-body-sm text-neutral-900 text-right tabular-nums">Rp 2.150.000</td>
            </tr>
            <tr class="bg-background">
              <td class="px-4 py-2 font-label text-label-sm text-neutral-900">Penjualan Non-Tunai (Debit / EDC)</td>
              <td class="px-4 py-2 font-body text-body-sm text-neutral-900 text-right tabular-nums">Rp 1.120.000</td>
            </tr>
            <tr class="bg-background">
              <td class="px-4 py-2 font-label text-label-sm text-neutral-900">Penjualan Non-Tunai (Transfer)</td>
              <td class="px-4 py-2 font-body text-body-sm text-neutral-900 text-right tabular-nums">Rp 550.000</td>
            </tr>
            <tr>
              <td class="px-4 py-2 font-body text-body-md text-neutral-600">Kas Masuk</td>
              <td class="px-4 py-2 font-body text-body-md text-neutral-900 text-right tabular-nums">Rp 150.000</td>
            </tr>
            <tr>
              <td class="px-4 py-2 font-body text-body-md text-neutral-600">Kas Keluar</td>
              <td class="px-4 py-2 font-body text-body-md text-on-danger-soft text-right tabular-nums">-Rp 70.000</td>
            </tr>
            <tr class="bg-primary-soft">
              <td class="px-4 py-3 font-label text-label-lg text-on-primary-soft">Kas Seharusnya (Tunai di Laci)</td>
              <td class="px-4 py-3 font-title text-title-lg text-on-primary-soft text-right tabular-nums">Rp 6.000.000</td>
            </tr>
          </tbody>
        </table>
              </div>
      </div>

      <!-- Kas Fisik & Live Selisih -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
        <label class="flex flex-col gap-1">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Kas Fisik (Rp) <span class="text-danger dark:text-on-danger-soft">*</span></span>
          <input name="physical_cash_amount" id="kas-fisik-input" type="number" value="6000000" class="h-10 px-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 text-right tabular-nums focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none">
        </label>

        <div class="flex flex-col gap-1">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Selisih</span>
          <div id="selisih-box" class="h-10 px-3 rounded border border-outline bg-success-soft text-on-success-soft flex items-center justify-between font-label text-label-lg tabular-nums">
            <span id="selisih-label">Sesuai</span>
            <span id="selisih-value">Rp 0</span>
          </div>
        </div>
      </div>

      <label class="flex flex-col gap-1">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-neutral-900">Catatan Tutup Shift</span>
        <textarea id="shifts--notes--r2" name="notes" rows="2" placeholder="Catatan tambahan apabila terdapat selisih kas atau pengeluaran mendadak..." class="p-3 rounded border border-outline bg-surface font-body text-body-md text-neutral-900 placeholder:text-neutral-400 focus:border-primary focus:ring-2 focus:ring-primary-ring focus:outline-none"></textarea>
      </label>

      <footer class="pt-3 border-t border-outline flex items-center justify-end gap-3">
        <a role="button" href="{{ route('dashboard.shell') }}" class="inline-flex items-center justify-center h-10 px-4 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
          <span data-design-text-token="label-lg">Batal</span>
        </a>
        <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center h-10 px-4 rounded bg-danger text-on-danger font-label text-label-lg hover:opacity-90">
          <span data-design-text-token="label-lg">Tutup Shift</span>
        </a>
      </footer>
    </section>

    </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>Di luar API v1 — tidak ada endpoint shift</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">500.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">opening_cash_amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">shifts.opening_cash_amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">—</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">notes</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">shifts.notes</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">6000000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">physical_cash_amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">shifts.physical_cash_amount</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">ERD v3: tabel shifts dikeluarkan dari Tahap 1 (sales.shift_id dihapus; kasir = sales.created_by). Shift kasir tercatat sebagai kebutuhan tabel tambahan.</p></section>
@endsection

@push('scripts')
    <script>
(function () {
      const expected = 6000000;
      const input = document.getElementById('kas-fisik-input');
      const box = document.getElementById('selisih-box');
      const label = document.getElementById('selisih-label');
      const val = document.getElementById('selisih-value');

      if (input && box && label && val) {
        input.addEventListener('input', function () {
          const actual = parseInt(input.value || '0', 10);
          const diff = actual - expected;
          const formatted = (diff < 0 ? '-' : diff > 0 ? '+' : '') + 'Rp ' + Math.abs(diff).toLocaleString('id-ID');
          val.textContent = formatted;
          if (diff === 0) {
            box.className = 'h-10 px-3 rounded border border-outline bg-success-soft text-on-success-soft flex items-center justify-between font-label text-label-lg tabular-nums';
            label.textContent = 'Sesuai';
          } else {
            box.className = 'h-10 px-3 rounded border border-outline bg-danger-soft text-on-danger-soft flex items-center justify-between font-label text-label-lg tabular-nums';
            label.textContent = 'Selisih';
          }
        });
      }
    })();
    </script>
@endpush
