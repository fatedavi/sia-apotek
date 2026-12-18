@extends('layouts.app')

@section('title', 'Pembayaran Berhasil & Struk 80mm')

@section('content')
{{-- Mockup hardcoded (Blade) — field mengikuti api_contract_v1.md; referensi visual: Mockup/pembayaran-berhasil.html. Tidak terhubung ke API/database. --}}
    <div class="flex flex-wrap items-center justify-center gap-8">
    
      <!-- Payment Success Modal -->
      <section role="dialog" aria-modal="true" aria-labelledby="modal-title" class="w-full max-w-md bg-surface border border-outline rounded-lg p-8 shadow-[0_10px_30px_rgba(15,23,42,0.15)] flex flex-col gap-6">
        <!-- Header with Green Check Icon -->
        <div class="flex flex-col items-center text-center gap-3">
          <div class="w-16 h-16 rounded-full bg-success-soft text-on-success-soft flex items-center justify-center">
            <span class="material-symbols-outlined text-[36px]" style="font-variation-settings: &#39;FILL&#39; 1;" aria-hidden="true">check_circle</span>
          </div>
          <div class="flex flex-col gap-1">
            <h1 id="modal-title" data-design-text-token="headline-lg" class="font-headline text-headline-lg text-neutral-900">
              Pembayaran Berhasil
            </h1>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-neutral-600 tabular-nums">
              No. Struk: <span class="font-semibold text-neutral-900">INV/20261203/0142</span>
            </p>
          </div>
        </div>

        <!-- Payment Breakdown -->
        <div class="bg-background border border-outline rounded-md p-4 flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">Total Tagihan</span>
            <span data-design-text-token="title-lg" class="font-title text-title-lg text-neutral-900 tabular-nums">Rp 185.500</span>
          </div>
          <div class="flex items-center justify-between">
            <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-600">Dibayar (Tunai)</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-neutral-900 tabular-nums">Rp 200.000</span>
          </div>
          <div class="pt-3 border-t border-outline flex items-center justify-between">
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-neutral-900">Kembalian</span>
            <span data-design-text-token="headline-md" class="font-headline text-headline-md text-on-success-soft tabular-nums">Rp 14.500</span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-3">
          <div class="grid grid-cols-2 gap-3">
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center gap-2 h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">print</span>
              <span data-design-text-token="label-lg">Cetak Struk</span>
            </a>
            <a role="button" href="#" onclick="return false;" class="inline-flex items-center justify-center gap-2 h-10 px-3 rounded bg-surface text-neutral-900 border border-outline font-label text-label-lg hover:bg-background">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">medication</span>
              <span data-design-text-token="label-lg">Cetak Etiket Obat</span>
            </a>
          </div>

          <a role="button" href="{{ route('penjualan.kasir') }}" class="w-full inline-flex items-center justify-center gap-2 h-12 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_shopping_cart</span>
            <span data-design-text-token="label-lg">Transaksi Baru</span>
          </a>
        </div>
      </section>

      <!-- 80mm Thermal Receipt Preview -->
      <aside aria-label="Pratinjau Struk — receipt.paper_width (80mm)" class="flex flex-col items-center gap-2">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-white bg-slate-900/70 px-3 py-1 rounded-full">
          Pratinjau Struk — receipt.paper_width (80mm)
        </span>

        <div class="w-80 bg-surface text-neutral-900 border border-outline rounded-md p-4 shadow-[0_10px_30px_rgba(15,23,42,0.15)] font-mono text-[12px] leading-relaxed">
          <!-- Pharmacy Header -->
          <div class="text-center pb-3 border-b border-dashed border-neutral-300">
            <p class="font-bold text-[14px] text-neutral-900">APOTEK SEHAT SENTOSA</p>
            <p class="text-neutral-600">Jl. Jend. Sudirman Kav. 45, Jakarta Pusat</p>
            <p class="text-neutral-600">Telp: (021) 555-0192 | SIA: 440/128/2026</p>
          </div>

          <!-- Meta Info -->
          <div class="py-2 border-b border-dashed border-neutral-300 flex flex-col gap-1 tabular-nums">
            <div class="flex justify-between">
              <span class="text-neutral-600">No. Struk</span>
              <span>INV/20261203/0142</span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-600">Tanggal</span>
              <span>03 Des 2026 14:35</span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-600">Kasir</span>
              <span>Dewi Lestari</span>
            </div>
          </div>

          <!-- Item List -->
          <div class="py-2 border-b border-dashed border-neutral-300 flex flex-col gap-2 tabular-nums">
            <div>
              <p class="font-semibold">Paracetamol 500mg (Strip)</p>
              <div class="flex justify-between text-neutral-600">
                <span>2 x Rp 10.000</span>
                <span class="text-neutral-900">Rp 20.000</span>
              </div>
            </div>
            <div>
              <p class="font-semibold">Amoxicillin 500mg (Strip)</p>
              <div class="flex justify-between text-neutral-600">
                <span>3 x Rp 15.000</span>
                <span class="text-neutral-900">Rp 45.000</span>
              </div>
            </div>
            <div>
              <p class="font-semibold">Vitamin C 1000mg (Botol)</p>
              <div class="flex justify-between text-neutral-600">
                <span>3 x Rp 35.000</span>
                <span class="text-neutral-900">Rp 105.000</span>
              </div>
            </div>
          </div>

          <!-- Totals -->
          <div class="py-2 border-b border-dashed border-neutral-300 flex flex-col gap-1 tabular-nums">
            <div class="flex justify-between">
              <span class="text-neutral-600">Subtotal</span>
              <span>Rp 170.000</span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-600">Diskon</span>
              <span>-Rp 3.200</span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-600">PPN (vat_rate_pct)</span>
              <span>Rp 18.700</span>
            </div>
            <div class="flex justify-between font-bold text-[14px] pt-1 border-t border-outline">
              <span>TOTAL</span>
              <span>Rp 185.500</span>
            </div>
            <div class="flex justify-between">
              <span class="text-neutral-600">Tunai</span>
              <span>Rp 200.000</span>
            </div>
            <div class="flex justify-between font-semibold">
              <span>Kembali</span>
              <span>Rp 14.500</span>
            </div>
          </div>

          <!-- Footer -->
          <div class="pt-3 text-center text-neutral-600">
            <p class="font-semibold text-neutral-900">Terima kasih, semoga lekas sembuh</p>
            <p class="mt-1">Barang yang sudah dibeli tidak dapat dikembalikan kecuali kesalahan resep.</p>
          </div>
        </div>
      </aside>

    </div>
    <section class="mt-6 border rounded-md p-4 shadow-[0_1px_2px_rgba(15,23,42,0.06)] bg-surface border-outline text-neutral-900"><h2 class="font-title text-title-lg text-neutral-900">Field Kontrak API</h2><p class="font-body text-body-sm text-neutral-600 mt-1">Catatan kontrak halaman ini — sengaja diletakkan di kotak bawah agar tidak mengganggu mockup di atasnya. Endpoint: <strong>GET /sales/{id}/receipt</strong></p><div class="overflow-x-auto mt-2"><table class="w-full text-left border-collapse"><thead><tr class="bg-background border-b border-outline"><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Nilai / tampilan di form</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Field</th><th class="px-3 py-2 font-label text-label-sm text-neutral-600">Asal tabel.kolom</th></tr></thead><tbody class="divide-y divide-outline"><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">INV/20261203/0142</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">number</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.number</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Rp 185.500</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">total_amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.total_amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Rp 200.000</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sale_payments.amount</td></tr><tr><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">Rp 14.500</td><td class="px-3 py-2 font-body text-body-sm text-neutral-900 tabular-nums">change_amount</td><td class="px-3 py-2 font-body text-body-sm text-neutral-600 tabular-nums">sales.change_amount</td></tr></tbody></table></div><p class="font-body text-body-sm text-neutral-600 mt-2">Receipt: sale (number, sale_at, items, payments, total_amount, change_amount), branch (name, address, license_number), pharmacist_name, receipt_settings (receipt.header, receipt.footer, receipt.paper_width).</p><p class="font-body text-body-sm text-neutral-600 mt-2">Field kontrak v1 — GET /sales/{id}/receipt — sale, branch, pharmacist_name, receipt_settings (receipt.header, receipt.footer, receipt.paper_width). Sale: number, status=pending|posted|void, rounding_amount, change_amount, payment_status, cogs_amount.</p></section>
@endsection
