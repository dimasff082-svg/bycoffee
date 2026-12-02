<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Status Pesanan - Meja {{ $tableNumber }} ({{ $sale->transaction_number }}) | {{ $storeName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ $storeLogo }}?v={{ md5($storeLogo) }}">
    <link rel="shortcut icon" href="{{ $storeLogo }}?v={{ md5($storeLogo) }}">
    <link rel="apple-touch-icon" href="{{ $storeLogo }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,800;1,600&display=swap" rel="stylesheet">
    <script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-resto { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="h-full flex flex-col justify-between text-slate-800 antialiased p-4 sm:p-6">

    <div class="max-w-md mx-auto w-full space-y-5">
        <!-- Top Nav Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <img src="{{ $storeLogo }}" alt="{{ $storeName }}" class="w-8 h-8 rounded-xl object-contain shadow-xs border border-amber-200 p-0.5 bg-white shrink-0" onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}'">
                <div class="leading-tight">
                    <span class="font-extrabold text-xs tracking-wider text-slate-900 block truncate">{{ $storeNameLine1 }}</span>
                    @if(!empty($storeNameLine2))
                        <span class="text-[10px] font-bold text-[#c59b27] block truncate">{{ $storeNameLine2 }}</span>
                    @endif
                </div>
            </div>
            <span class="px-3 py-1 rounded-xl text-xs font-black bg-amber-100 text-amber-900 border border-amber-300">
                Meja {{ $tableNumber }}
            </span>
        </div>

        <!-- Order Card Status -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xl text-center space-y-5">
            @if($sale->isPaid())
                <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center shadow-md shadow-emerald-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @else
                <div class="w-16 h-16 rounded-3xl bg-amber-100 text-amber-600 mx-auto flex items-center justify-center shadow-md shadow-amber-500/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            @endif

            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    {{ $sale->isPaid() ? 'Pesanan Lunas & Sedang Diproses' : 'Pesanan Berhasil Dikirim' }}
                </span>
                <h2 class="text-2xl font-black text-slate-900 font-mono mt-0.5">{{ $sale->transaction_number }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $sale->transaction_date->format('d/m/Y H:i') }} WIB &bull; Meja {{ $tableNumber }}
                </p>
            </div>

            <!-- Two Statuses: Dapur & Kasir -->
            <div class="grid grid-cols-2 gap-3 pt-2 text-left">
                <!-- Status Dapur -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Dapur</span>
                    @if($sale->order_status === 'completed')
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-emerald-700">
                            &check; Selesai Dimasak
                        </span>
                    @elseif($sale->order_status === 'processing')
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-blue-700 animate-pulse">
                            &bull; Sedang Dimasak
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-amber-700">
                            &bull; Menunggu Antrean
                        </span>
                    @endif
                </div>

                <!-- Status Pembayaran -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Status Pembayaran</span>
                    @if($sale->isPaid())
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-emerald-700">
                            &check; Lunas
                        </span>
                        <span class="text-[10px] text-emerald-600 block mt-0.5">({{ $sale->payment?->methodLabel() ?? 'Lunas' }})</span>
                    @elseif($sale->hasPaymentProof())
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-amber-700">
                            &bull; Bukti Terkirim
                        </span>
                        <span class="text-[10px] text-amber-600 block mt-0.5">Menunggu Konfirmasi Kasir</span>
                    @elseif($sale->open_bill_id)
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-emerald-800">
                            &bull; Open Bill Meja
                        </span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">Bayar di Kasir Nanti</span>
                    @else
                        <span class="inline-flex items-center gap-1 font-extrabold text-xs text-rose-700">
                            &bull; Belum Dibayar
                        </span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">Bayar di Kasir</span>
                    @endif
                </div>
            </div>

            @if($sale->hasPaymentProof())
                <!-- Kartu Bukti Pembayaran yang Dikirim Pelanggan -->
                <div class="p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200/80 flex items-center justify-between text-left">
                    <div class="flex items-center gap-3">
                        <img src="{{ $sale->payment_proof_url }}" alt="Bukti Pembayaran" class="w-12 h-12 object-cover rounded-xl border border-amber-300 shrink-0 shadow-2xs">
                        <div>
                            <span class="text-xs font-bold text-amber-950 block">Bukti Pembayaran {{ $sale->payment?->methodLabel() ?? 'QRIS / Transfer' }}</span>
                            <span class="text-[11px] text-amber-800">Telah diterima sistem &bull; Kasir sedang memverifikasi</span>
                        </div>
                    </div>
                    <a href="{{ $sale->payment_proof_url }}" target="_blank" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-50 border border-amber-300 text-[11px] font-bold text-amber-900 shadow-2xs transition">
                        Buka Foto
                    </a>
                </div>
            @endif

            <!-- Rincian Item Pesanan -->
            <div class="pt-4 border-t border-slate-100 text-left space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Rincian Menu:</span>
                <div class="divide-y divide-slate-100 max-h-48 overflow-y-auto text-xs">
                    @foreach($sale->items as $item)
                        <div class="py-2 flex items-center justify-between">
                            <span class="text-slate-800 font-medium">{{ $item->quantity }}x {{ $item->product_name_snapshot }}</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase">Total Tagihan:</span>
                    <span class="text-xl font-black text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Petunjuk & Tombol Pembayaran -->
            @if($sale->isPaid())
                <div class="bg-emerald-50 border border-emerald-200/80 p-4 rounded-2xl text-xs text-emerald-900 text-left leading-relaxed">
                    <div class="flex items-center gap-2 font-black text-emerald-800 mb-1">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Pembayaran Berhasil Diterima
                    </div>
                    Terima kasih! Pesanan Anda telah <strong>Lunas</strong> via {{ $sale->payment?->methodLabel() ?? 'Midtrans' }}. Tim dapur kami sedang menyiapkan hidangan lezat untuk Anda.
                </div>
            @elseif($sale->open_bill_id)
                <div class="bg-emerald-50/60 border border-emerald-300 p-4 rounded-2xl text-xs text-emerald-950 text-left leading-relaxed">
                    <span class="font-extrabold text-emerald-900 block mb-1">Tagihan Tergabung (Open Bill):</span>
                    Pesanan ini secara otomatis dimasukkan ke tagihan <strong>Open Bill Meja {{ $tableNumber }}</strong>. Anda dapat menikmati pesanan terlebih dahulu, dan melunasi seluruh tagihan sekaligus di kasir sebelum pulang.
                </div>
            @elseif($sale->hasPaymentProof() || in_array($sale->payment?->method, ['qris', 'transfer'], true))
                {{-- Pesanan yang sudah dibayar via QRIS atau Transfer Bank tidak menampilkan QRIS/Midtrans maupun opsi bayar tunai di kasir --}}
            @else
                <!-- Pilihan Pembayaran untuk Pesanan Bayar di Kasir: Gambar QRIS Toko & Info Tunai Kasir -->
                @php
                    $resolvedStatusQris = $qrisImage ?? ($storeQrisImage ?? null);
                @endphp
                <div class="space-y-3">
                    <div class="p-4 rounded-2xl border-2 border-emerald-500 bg-emerald-50/40 space-y-3 text-center">
                        <div class="flex items-center justify-between border-b border-emerald-200/70 pb-2 text-left">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-500 block">Alternatif Bayar Non-Tunai</span>
                                <span class="text-xs font-extrabold text-slate-900">{{ $qrisName ?? $storeName }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-600 text-white shadow-2xs">QRIS Resmi</span>
                        </div>

                        @if(!empty($resolvedStatusQris))
                            <div class="bg-white rounded-2xl p-3 border border-emerald-200 flex flex-col items-center space-y-2.5 shadow-2xs">
                                <div class="inline-flex items-center justify-center p-1.5 bg-white border border-slate-200 rounded-2xl">
                                    <img src="{{ $resolvedStatusQris }}" alt="QRIS {{ $storeName }}"
                                        class="w-auto h-auto max-w-[240px] max-h-72 object-contain rounded-xl block">
                                </div>
                                <a href="{{ $resolvedStatusQris }}" download="QRIS-{{ \Illuminate\Support\Str::slug($storeName) }}.png"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition active:scale-95">
                                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    <span>Download QRIS</span>
                                </a>
                            </div>
                        @else
                            <div class="bg-white border border-dashed border-emerald-300 rounded-xl p-3 text-xs text-slate-600">
                                Gambar QRIS toko belum diunggah oleh Admin.
                            </div>
                        @endif

                        @if(!empty($qrisNotes))
                            <p class="text-[11px] text-slate-600 leading-relaxed text-left bg-white/80 p-2.5 rounded-xl border border-emerald-200/60">
                                <strong class="text-slate-800">Petunjuk QRIS:</strong> {{ $qrisNotes }}
                            </p>
                        @endif
                    </div>

                    <div class="bg-amber-50 p-4 rounded-2xl text-xs text-amber-900 text-left leading-relaxed border border-amber-200/60">
                        <span class="font-bold block mb-0.5">Opsi Bayar Tunai di Kasir:</span>
                        Jika ingin membayar secara tunai, silakan menuju ke meja kasir dan sebutkan <strong>Meja {{ $tableNumber }}</strong> atau No. Pesanan: <strong>{{ $sale->transaction_number }}</strong>.
                    </div>
                </div>
            @endif

            <!-- Tombol Navigasi Bawah -->
            <div class="space-y-2 pt-2">
                <button type="button" onclick="window.location.reload()"
                    class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Segarkan Status (Refresh)
                </button>

                <a href="{{ route('order.index', $tableNumber) }}"
                    class="w-full block py-3 rounded-2xl bg-slate-900 hover:bg-black text-white text-xs font-black shadow-md transition transform hover:scale-105 active:scale-95">
                    + Pesan Menu Tambahan
                </a>
            </div>
        </div>
    </div>

    @if($sale->isUnpaid() && $sale->snap_token)
    <script>
        function payNow() {
            if (!window.snap) {
                alert('Midtrans Snap SDK sedang dimuat, silakan coba beberapa detik lagi.');
                return;
            }

            window.snap.pay('{{ $sale->snap_token }}', {
                onSuccess: async function(result) {
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        await fetch('{{ route("order.midtrans_success", [$tableNumber, $sale->id]) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                transaction_id: result.transaction_id || result.order_id,
                                result: result
                            })
                        });
                    } catch (err) {
                        console.error('Callback error:', err);
                    }
                    window.location.reload();
                },
                onPending: function(result) {
                    window.location.reload();
                },
                onError: function(result) {
                    alert('Pembayaran online belum berhasil: ' + (result.status_message || 'Silakan coba lagi atau bayar ke kasir.'));
                    window.location.reload();
                },
                onClose: function() {
                    // Penutupan popup tanpa bayar
                }
            });
        }
    </script>
    @endif

</body>
</html>
