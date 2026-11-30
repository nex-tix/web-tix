<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<meta name="csrf-token" content="<?= csrf_hash() ?>">
<meta name="csrf-name" content="<?= csrf_token() ?>">

<main class="flex-1 overflow-y-auto" data-purpose="pos-workspace">
    <div id="pos-alert" class="hidden mb-4 p-3 rounded-lg border text-sm"></div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-2 border-b border-slate-200">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">POS Loket</h2>
            <p class="text-sm text-slate-500 mt-0.5">Input transaksi tiket pengunjung &amp; cetak tiket fisik pertunjukan.</p>
        </div>
        <div class="mt-3 sm:mt-0 flex flex-wrap items-center gap-2.5">
            <button class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-slate-600 bg-white border border-slate-300 rounded-lg shadow-sm hover:bg-slate-50 active:bg-slate-100 transition" onclick="resetTransaction()" type="button">
                <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Bersihkan Form
            </button>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5" data-purpose="visitor-form-card">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 rounded-md bg-brand-charcoal text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">1. Data Pengunjung</h3>
                    </div>
                    <span class="text-xs text-brand-red font-medium">* Wajib diisi perwakilan</span>
                </div>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider" for="visitor-name">
                                Nama Pengunjung / Perwakilan
                            </label>
                        </div>
                        <input class="input-design input-text w-full text-sm rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition px-3 py-2" id="visitor-name" placeholder="Contoh: Budi Santoso / John Doe" type="text" />
                        <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="customer_name"></p>
                        <!-- Hint muncul saat mode guide aktif tapi belum ada guide dipilih -->
                        <p id="visitor-name-hint" class="hidden mt-1 text-xs font-medium text-amber-600">Pilih guide terlebih dahulu untuk mengisi nama.</p>
                        <!-- Sumber nama: hanya satu yang boleh tercentang (Pengunjung ATAU Guide) -->
                        <div class="flex items-center gap-5 mt-2.5">
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 cursor-pointer select-none" for="name-source-visitor">
                                <input class="w-4 h-4 rounded border-slate-300 text-brand-charcoal accent-brand-charcoal focus:ring-brand-red cursor-pointer" id="name-source-visitor" type="checkbox" checked>
                                Pengunjung
                            </label>
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 cursor-pointer select-none" for="name-source-guide">
                                <input class="w-4 h-4 rounded border-slate-300 text-brand-charcoal accent-brand-charcoal focus:ring-brand-red cursor-pointer" id="name-source-guide" type="checkbox">
                                Guide
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kategori Asal Pengunjung <span class="text-brand-red">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3" data-purpose="origin-category-toggle">
                            <button class="flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-brand-charcoal bg-brand-charcoal text-white transition-all shadow-sm" id="btn-origin-domestik" onclick="setOrigin('domestik')" type="button">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                                Domestik (WNI)
                            </button>
                            <button class="flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-slate-200 bg-white text-slate-600 hover:border-slate-300 transition-all" id="btn-origin-mancanegara" onclick="setOrigin('mancanegara')" type="button">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                    <path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                                Internasional (WNA)
                            </button>
                        </div>
                        <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="origin_type"></p>
                    </div>
                    <div class="space-y-1" id="field-domestik">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="visitor-city">
                            Kota / Kabupaten Asal
                        </label>
                        <input class="input-design input-text w-full text-sm rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition px-3 py-2" id="visitor-city" placeholder="Contoh: Jakarta Selatan, Surabaya, Denpasar" type="text" />
                        <p class="field-error hidden text-xs text-rose-600" data-error="origin"></p>
                    </div>
                    <div class="space-y-1 hidden" id="field-mancanegara">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="visitor-country">
                            Negara Asal (Country)
                        </label>
                        <select class="input-design w-full text-sm text-black rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition px-3 py-2" id="visitor-country" data-has-arrow>
                            <option value="Australia">Australia</option>
                            <option value="France">France</option>
                            <option value="India">India</option>
                            <option value="United States">United States</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="Germany">Germany</option>
                            <option value="Japan">Japan</option>
                            <option value="Singapore">Singapore</option>
                            <option value="Malaysia">Malaysia</option>
                            <option value="Lainnya">Lainnya / Other</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="visitor-phone">
                                No. WhatsApp / HP
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-semibold text-slate-500"></span>
                                <input class="input-design input-text w-full pl-12 text-sm rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition py-2" id="visitor-phone" placeholder="081234567890" type="number" />
                            </div>
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="phone"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="visitor-address">
                                Hotel / Alamat di Bali
                            </label>
                            <input class="input-design input-text w-full text-sm rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition px-3 py-2" id="visitor-address" placeholder="Contoh: Hotel Padang-Padang / Villa Jimbaran" type="text" />
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="address"></p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5" data-purpose="ticket-selection-card">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 rounded-md bg-brand-charcoal text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm tracking-wide uppercase">2. Tiket &amp; Mode Pembelian</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 font-medium">Tgl Tiket:</span>
                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-md text-xs font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <?= date('j M Y') ?> (HARI INI)
                        </span>
                    </div>
                </div>
                <!-- Status Banner Kategori Otomatis -->
                <div class="pos-mode-banner state-neutral" id="auto-mode-box">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg banner-icon flex items-center justify-center shrink-0 transition-all" id="auto-mode-icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="font-bold block text-sm banner-title" id="auto-mode-title">Pilih Tiket Pengunjung</span>
                            <span class="text-[11px] banner-subtitle" id="auto-mode-subtitle">1 orang = Individual | >1 orang = Rombongan / Group</span>
                        </div>
                    </div>
                    <div class="font-bold px-3 py-1.5 rounded-lg border text-xs shadow-xs banner-badge" id="auto-mode-badge">
                        Total: <span class="font-extrabold text-sm banner-qty" id="total-qty-display">0</span> Orang
                    </div>
                </div>
                <p class="field-error hidden mt-1 text-xs text-rose-600 mb-3" data-error="ticket_items"></p>

                <!-- Guide Selection Card -->
                <div class="mb-3 p-3.5 rounded-xl border border-slate-200 bg-white transition-all" id="guide-selection-section">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-brand-charcoal text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-brand-gold" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M10 9.05a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5" />
                                    <path d="M2 1a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zM1 3a1 1 0 0 1 1-1h2v2H1zm4 10V2h9a1 1 0 0 1 1 1v9c0 .285-.12.543-.31.725C14.15 11.494 12.822 10 10 10c-3.037 0-4.345 1.73-4.798 3zm-4-2h3v2H2a1 1 0 0 1-1-1zm3-1H1V8h3zm0-3H1V5h3z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800 tracking-wide uppercase">Gunakan Layanan Pemandu / Tour Guide?</h4>
                                <p class="text-[11px] text-slate-500">Opsional, tanpa biaya tambahan untuk pengunjung</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 bg-white p-1 rounded-lg border border-slate-200 shadow-xs">
                            <button type="button" id="btn-guide-no" onclick="setGuideEnabled(false)" class="px-3 py-1 rounded text-xs font-bold transition-all bg-brand-charcoal text-white shadow-xs">
                                Tidak
                            </button>
                            <button type="button" id="btn-guide-yes" onclick="setGuideEnabled(true)" class="px-3 py-1 rounded text-xs font-bold transition-all text-slate-600 hover:text-slate-900">
                                Ya
                            </button>
                        </div>
                    </div>

                    <!-- Dropdown guide (hanya tampil jika Ya) -->
                    <div id="guide-dropdown-container" class="mt-3 pt-3 border-t border-slate-200 hidden">
                        <!-- Baris label + tombol tambah guide tanpa pindah halaman -->
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="select-guide" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Pilih Pemandu Wisata (Guide) <span class="text-brand-red">*</span>
                            </label>
                            <button type="button" onclick="openPosGuideModal()" class="inline-flex items-center gap-1 text-[11px] font-bold text-brand-red hover:text-slate-900 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Guide
                            </button>
                        </div>
                        <?php $guides = $guides ?? []; ?>
                        <?php if (empty($guides)): ?>
                            <!-- State kosong: warning ini dihapus otomatis setelah guide pertama tersimpan -->
                            <div id="guide-empty-state" class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                <span>Belum ada data guide aktif di sistem. Tambahkan lewat tombol di atas, atau kelola di menu <a href="<?= base_url('admin/guides') ?>" class="font-bold underline">Guides</a>.</span>
                            </div>
                        <?php else: ?>
                            <select id="select-guide" onchange="onGuideSelected(this.value)" class="input-design form-select w-full text-sm font-semibold rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red">
                                <option value="">-- Pilih Guide --</option>
                                <?php foreach ($guides as $gd): ?>
                                    <?php
                                    $langs = is_array($gd['languages']) ? $gd['languages'] : (is_string($gd['languages']) ? json_decode($gd['languages'], true) : []);
                                    $langText = !empty($langs) && is_array($langs) ? ' (' . implode(', ', $langs) . ')' : '';
                                    ?>
                                    <option value="<?= $gd['id'] ?>" data-name="<?= esc($gd['name']) ?>" data-code="<?= esc($gd['code']) ?>">
                                        [<?= esc($gd['code']) ?>] <?= esc($gd['name']) ?><?= esc($langText) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="guide_id"></p>
                            <div id="guide-selected-info" class="mt-2 text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg p-2.5 flex items-center justify-between hidden">
                                <span class="font-medium">Guide terpilih: <strong id="guide-selected-name">-</strong></span>
                                <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded">Tercatat di Struk</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- div session tiket -->
                <div class=" mb-2 inline-flex items-center bg-slate-100 p-1 rounded-lg border border-slate-200 shadow-xs">
                    <span class="text-[11px] font-bold text-slate-500 uppercase px-2 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-brand-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path clip-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" fill-rule="evenodd"></path>
                        </svg>
                        Sesi:
                    </span>
                    <button type="button" id="btn-session-1" onclick="setShowTime('<?= esc($showTimes['session_1']) ?>', 1)"
                        class="session-btn px-2.5 py-1 text-xs font-bold rounded-md transition shadow-xs bg-brand-charcoal text-white">
                        <?= esc($showTimes['session_1']) ?> WITA
                    </button>
                    <button type="button" id="btn-session-2" onclick="setShowTime('<?= esc($showTimes['session_2']) ?>', 2)"
                        class="session-btn px-2.5 py-1 text-xs font-bold rounded-md transition text-slate-600 hover:text-slate-900">
                        <?= esc($showTimes['session_2']) ?> WITA
                    </button>
                </div>

                <div class="space-y-3" id="tickets-container"></div>
            </section>
        </div>
        <div class="lg:col-span-5 space-y-6">
            <section class="bg-white rounded-xl shadow-md border border-slate-200" data-purpose="checkout-card">
                <div class="bg-brand-charcoal text-white px-5 py-4 flex items-center justify-between rounded-t-xl">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <div>
                            <h3 class="font-bold text-sm tracking-wide">Ringkasan Transaksi</h3>
                        </div>
                    </div>
                    <span class="text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-white/20 text-white tracking-wider" id="summary-mode-badge">INDIVIDUAL</span>
                </div>
                <div class="px-5 py-2.5 bg-dark-50/70 border-b border-amber-200/60 text-xs flex justify-between items-center text-amber-900">
                    <span class="font-medium text-amber-700">Jadwal Sesi:</span>
                    <span class="font-bold" id="summary-show-time"><?= esc($showTimes['session_1']) ?> WITA</span>
                </div>
                <div class="px-5 py-3 border-b border-slate-200 text-xs flex justify-between items-center">
                    <div>
                        <span class="text-slate-400">Pengunjung:</span>
                        <span class="font-bold text-slate-800 ml-1" id="summary-visitor-name">- Belum Diisi -</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-400">Kategori:</span>
                        <span class="font-bold text-slate-800 ml-1" id="summary-visitor-origin">Domestik (0 Orang)</span>
                    </div>
                </div>
                <div class="px-5 py-2.5 border-b border-slate-200 text-xs flex justify-between items-center hidden" id="summary-guide-row">
                    <span class="text-slate-500">Pemandu / Guide:</span>
                    <span class="font-bold text-slate-800" id="summary-guide-name">-</span>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="space-y-2 min-h-[70px]" id="receipt-items-list">
                        <p class="text-xs text-slate-400 italic text-center py-4">Belum ada tiket yang dipilih.</p>
                    </div>
                    <div class="border-t border-dashed border-slate-300 my-3 pt-3 space-y-1.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-800" id="summary-subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-emerald-600">
                            <span>Diskon</span>
                            <span class="font-semibold" id="summary-discount">- Rp 0</span>
                        </div>
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                            <span>TOTAL TAGIHAN</span>
                            <span class="text-brand-red text-lg" id="summary-total">Rp 0</span>
                        </div>
                    </div>
                </div>
                <div class="p-5 bg-white border-t border-slate-200 rounded-b-xl" data-purpose="payment-methods">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Metode Pembayaran</label>
                    <p class="field-error hidden text-xs text-rose-600 mb-2" data-error="payment_method"></p>
                    <div class="grid grid-cols-2 gap-2 mb-4">
                        <button class="py-2 px-3 text-xs font-bold rounded-lg border-2 border-brand-red bg-brand-red text-white flex items-center justify-center gap-1.5 transition" id="pay-method-cash" onclick="setPaymentMethod('cash')" type="button">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            Tunai (Cash)
                        </button>
                        <button class="py-2 px-3 text-xs font-bold rounded-lg border-2 border-slate-200 bg-white text-slate-700 hover:border-slate-300 flex items-center justify-center gap-1.5 transition" id="pay-method-edc" onclick="setPaymentMethod('edc')" type="button">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            Debit
                        </button>
                    </div>
                    <div class="space-y-3" id="cash-container">
                        <div>
                            <span class="block text-[11px] font-semibold text-slate-500 mb-1.5">Preset Cepat Uang Diterima:</span>
                            <div class="grid grid-cols-3 gap-2">
                                <button class="py-1.5 px-2 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-100 active:bg-slate-200" onclick="setExactCash()" type="button">Uang Pas</button>
                                <button class="py-1.5 px-2 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-100 active:bg-slate-200" onclick="setPresetCash(300000)" type="button">300.000</button>
                                <button class="py-1.5 px-2 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-100 active:bg-slate-200" onclick="setPresetCash(500000)" type="button">500.000</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="cash-received">Nominal Uang Diterima</label>
                            <!-- Prefix "Rp" di luar input (bukan overlay) agar tidak menindih nominal -->
                            <div class="flex items-stretch">
                                <span class="input-design input-prefix flex items-center px-3 text-xs font-bold text-slate-700 rounded-r-none border-r-0">Rp</span>
                                <input class="input-design input-text flex-1 text-base font-bold rounded-l-none text-slate-900" id="cash-received" min="0" placeholder="0" step="5000" type="number" />
                            </div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 mt-3" for="discount_given">Jumlah Diskon</label>
                            <div class="flex items-stretch">
                                <span class="input-design input-prefix flex items-center px-3 text-xs font-bold text-slate-700 rounded-r-none border-r-0">%</span>
                                <input name="discount_percent" class="input-design input-text flex-1 text-base font-bold rounded-l-none text-slate-900" id="discount_given" min="0" max="100" placeholder="0" step="1" type="number" />
                            </div>
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="cash_paid"></p>
                        </div>
                        <div class="p-3 rounded-lg border text-xs bg-white border-slate-200 text-slate-600 flex justify-between items-center" id="change-box">Kembalian: Rp 0</div>
                    </div>
                    <div class="space-y-3 hidden" id="edc-container">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="edc-ref">Nomor Approval / Referensi EDC <span class="text-brand-red">*</span></label>
                            <input class=" input-text w-full text-sm font-mono rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red transition px-3 py-2" id="edc-ref" placeholder="Contoh: EDC-BCA-982314" type="text" />
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="payment_reference"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" for="edc-bank">Bank EDC <span class="text-brand-red">*</span></label>
                            <select class="input-design form-select" <?= empty($banks) ? 'disabled' : '' ?> id="edc-bank">
                                <?php if (empty($banks)): ?>
                                    <option class="text-center" value="" selected>Belum ada bank aktif</option>
                                <?php else: ?>
                                    <option value="" disabled>-- Pilih Bank --</option>
                                    <?php foreach ($banks as $bank): ?>
                                        <option value="<?= (int) $bank['id'] ?>"><?= esc($bank['name']) ?> (<?= esc($bank['code']) ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <p class="field-error hidden mt-1 text-xs text-rose-600" data-error="bank_id"></p>
                        </div>
                        <div class="flex items-center gap-2 p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewbox="0 0 20 20">
                                <path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path>
                            </svg>
                            <span>Terminal EDC siap swipe/dip kartu ATM/Debit/QRIS</span>
                        </div>
                    </div>
                    <div class="mt-6 space-y-2">
                        <button class="w-full py-3.5 px-4 rounded-xl bg-brand-red hover:bg-brand-redHover active:scale-[0.99] text-white font-extrabold text-sm tracking-wide shadow-lg shadow-brand-red/30 transition flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed" id="btn-submit-order" onclick="processOrder()" type="button">
                            <svg id="btn-submit-spinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span id="btn-submit-label">BAYAR &amp; CETAK TIKET</span>
                        </button>
                        <button class="w-full py-2 px-4 rounded-lg bg-transparent hover:bg-slate-200/60 text-slate-600 font-semibold text-xs transition" onclick="resetTransaction()" type="button">Batal / Reset Transaksi</button>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<!-- Modal Tambah Guide: simpan ke tabel guides lalu langsung pilih di dropdown POS -->
<div class="modal fade" id="posGuideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="posGuideForm" method="POST" action="<?= base_url('admin/guides/store') ?>" class="needs-validation" novalidate>
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="posGuideModalTitle">Tambah Guide</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-gray small mb-3">Guide baru otomatis tersimpan ke menu Guides dan langsung terpilih pada transaksi ini.</p>

                    <input type="hidden" id="ng-code" name="code" value="">

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="ng-name" class="form-label">Nama Guide <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ng-name" name="name" placeholder="Contoh: Wayan Suardana" required>
                            <div class="invalid-feedback">Kolom nama guide tidak boleh kosong.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="ng-phone" class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ng-phone" name="phone" placeholder="Contoh: 081234567890" required>
                            <div class="invalid-feedback">Kolom no. HP / WhatsApp tidak boleh kosong.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="ng-email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="ng-email" name="email" placeholder="Contoh: guide@gmail.com" required>
                            <div class="invalid-feedback">Kolom email tidak boleh kosong.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="ng-gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="ng-gender" name="gender" required>
                                <option value="" selected disabled>- Pilih Gender -</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <div class="invalid-feedback">Kolom jenis kelamin tidak boleh kosong.</div>
                        </div>
                        <div class="col-md-8">
                            <label for="ng-languages" class="form-label">Bahasa yang Dikuasai <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ng-languages" name="languages" placeholder="Indonesia, English" required>
                            <div class="invalid-feedback">Kolom bahasa yang dikuasai tidak boleh kosong.</div>
                            <div class="form-text">Pisahkan dengan koma.</div>
                        </div>

                        <div class="col-12">
                            <label for="ng-notes" class="form-label">Catatan Tambahan</label>
                            <textarea class="form-control" id="ng-notes" name="notes" rows="2" placeholder="Catatan opsional mengenai guide ini..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="posGuideSubmitBtn">Simpan &amp; Pilih Guide</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const ticketTypes = <?= json_encode($ticketTypes) ?>;
    const ticketTypesById = Object.fromEntries(ticketTypes.map(t => [t.id, t]));
    const csrfName = document.querySelector('meta[name="csrf-name"]')?.content || 'csrf_test_name';
    const posLimits = <?= json_encode($posLimits) ?>;
    const showTimes = <?= json_encode($showTimes ?? ['session_1' => '17:00 - 18:00', 'session_2' => '19:00 - 20:00']) ?>;
    const ticketPrices = <?= json_encode($ticketPrices ?? []) ?>;

    const posState = {
        show_time: <?= json_encode($showTimes['session_1'] ?? '17:00 - 18:00') ?>,
        origin: 'domestik',
        mode: 'individual',
        payment: 'cash',
        quantities: {},
        guide_enabled: false,
        guide_id: null,
        guide_name: ''
    };
    ticketTypes.forEach(t => posState.quantities[t.id] = 0);

    function setShowTime(time, sessionIdx) {
        posState.show_time = time;
        const btn1 = document.getElementById('btn-session-1');
        const btn2 = document.getElementById('btn-session-2');
        if (sessionIdx === 1) {
            if (btn1) btn1.className = 'session-btn px-2.5 py-1 text-xs font-bold rounded-md transition shadow-xs bg-brand-charcoal text-white';
            if (btn2) btn2.className = 'session-btn px-2.5 py-1 text-xs font-bold rounded-md transition text-slate-600 hover:text-slate-900';
        } else {
            if (btn2) btn2.className = 'session-btn px-2.5 py-1 text-xs font-bold rounded-md transition shadow-xs bg-brand-charcoal text-white';
            if (btn1) btn1.className = 'session-btn px-2.5 py-1 text-xs font-bold rounded-md transition text-slate-600 hover:text-slate-900';
        }
        const summaryShowTime = document.getElementById('summary-show-time');
        if (summaryShowTime) summaryShowTime.textContent = `${time} WITA`;
    }

    function getTicketUnitPrice(t) {
        const origin = (posState.origin === 'mancanegara' || posState.origin === 'international') ? 'international' : 'domestic';
        const nameLower = (t.name || '').toLowerCase();
        const typeKey = (nameLower.includes('child') || nameLower.includes('anak')) ? 'child' : 'adult';
        if (ticketPrices && ticketPrices[origin] && ticketPrices[origin][typeKey] !== undefined) {
            return parseFloat(ticketPrices[origin][typeKey]);
        }
        return parseFloat(t.price || 0);
    }

    const limits = {
        individual: {
            min: 1,
            max: posLimits?.max_individual_per_tx ?? 2
        },
        rombongan: {
            min: posLimits?.min_group_size ?? 3,
            max: posLimits?.max_group_members ?? 'unlimited'
        }
    };
    const posStateCategory = () => totalQty() > 1 ? 'group' : 'individual';
    const rupiah = value => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value || 0);
    const totalQty = () => Object.values(posState.quantities).reduce((a, b) => a + b, 0);
    const globalDiscountPercent = () => {
        const v = parseFloat(document.getElementById('discount_given')?.value) || 0;
        return Math.max(0, Math.min(100, v));
    };
    const subtotalPrice = () => {
        let sum = 0;
        for (const t of ticketTypes) {
            const qty = posState.quantities[t.id] || 0;
            if (!qty) continue;
            sum += qty * getTicketUnitPrice(t);
        }
        return Math.round(sum);
    };
    const totalPrice = () => {
        const subtotal = subtotalPrice();
        const discount = Math.round(subtotal * globalDiscountPercent() / 100);
        return subtotal - discount;
    };

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || '';
    }

    function showAlert(message, type = 'error') {
        const el = document.getElementById('pos-alert');
        el.textContent = message;
        el.className = 'mb-4 p-3 rounded-lg border text-sm ' + (type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-700');
        el.classList.remove('hidden');
        el.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    function hideAlert() {
        document.getElementById('pos-alert').classList.add('hidden');
    }

    function clearFieldErrors() {
        document.querySelectorAll('.field-error').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        document.querySelectorAll('.border-rose-400').forEach(el => el.classList.remove('border-rose-400', 'ring-rose-400'));
        hideAlert();
    }

    function showFieldErrors(errors) {
        const map = {
            customer_name: 'customer_name',
            origin_type: 'origin_type',
            origin: 'origin',
            phone: 'phone',
            address: 'address',
            ticket_category: 'ticket_category',
            payment_method: 'payment_method',
            payment_reference: 'payment_reference',
            bank_id: 'bank_id',
            ticket_items: 'ticket_items'
        };
        let generalMessages = [];
        for (const [field, msg] of Object.entries(errors)) {
            const key = map[field] || field;
            const el = document.querySelector(`[data-error="${key}"]`);
            if (el) {
                el.textContent = msg;
                el.classList.remove('hidden');
                const inputMap = {
                    customer_name: 'visitor-name',
                    origin: posState.origin === 'domestik' ? 'visitor-city' : 'visitor-country',
                    phone: 'visitor-phone',
                    address: 'visitor-address'
                };
                if (inputMap[key]) {
                    const inp = document.getElementById(inputMap[key]);
                    if (inp) inp.classList.add('border-rose-400', 'ring-rose-400');
                }
            } else {
                generalMessages.push(msg);
            }
        }
        if (generalMessages.length) showAlert(generalMessages.join(' '));
    }

    function setFieldError(key, message) {
        const el = document.querySelector(`[data-error="${key}"]`);
        if (el) {
            el.textContent = message;
            el.classList.remove('hidden');
        } else {
            showAlert(message);
        }
    }

    function setOrigin(origin) {
        posState.origin = origin;
        document.getElementById('field-domestik').classList.toggle('hidden', origin !== 'domestik');
        document.getElementById('field-mancanegara').classList.toggle('hidden', origin !== 'mancanegara');
        document.getElementById('btn-origin-domestik').className = origin === 'domestik' ? 'flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-brand-charcoal bg-brand-charcoal text-white transition-all shadow-sm' : 'flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-slate-200 bg-white text-slate-600 hover:border-slate-300 transition-all';
        document.getElementById('btn-origin-mancanegara').className = origin === 'mancanegara' ? 'flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-brand-charcoal bg-brand-charcoal text-white transition-all shadow-sm' : 'flex items-center justify-center gap-2 py-2 px-3 text-sm font-semibold rounded-lg border-2 border-slate-200 bg-white text-slate-600 hover:border-slate-300 transition-all';
        document.getElementById('summary-visitor-origin').textContent = (origin === 'domestik' ? 'Domestik (WNI)' : 'Mancanegara (WNA)') + ` (${totalQty()} Orang)`;
        clearFieldErrors();
        renderTickets();
        renderCart();
    }

    function renderTickets() {
        const container = document.getElementById('tickets-container');
        if (!ticketTypes.length) {
            container.innerHTML = '<p class="text-xs text-slate-400 italic text-center py-6 border border-dashed border-slate-200 rounded-lg">Belum ada jenis tiket aktif.</p>';
            return;
        }
        container.innerHTML = ticketTypes.map(t => {
            const qty = posState.quantities[t.id] || 0;
            const price = getTicketUnitPrice(t);
            return `<div class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 transition bg-white shadow-xs">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2"><span class="font-bold text-sm text-slate-800">${t.name}</span></div>
                            <div class="flex items-baseline gap-2">
                                <p class="text-sm font-extrabold text-brand-red">${rupiah(price)} <span class="text-[11px] font-normal text-slate-400">/ orang</span></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="w-8 h-8 rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 active:bg-slate-200 font-bold flex items-center justify-center transition shadow-xs" onclick="updateQty(${t.id}, -1)" type="button">-</button>
                            <span class="w-10 text-center text-base font-extrabold text-slate-800">${qty}</span>
                            <button class="w-8 h-8 rounded-lg bg-brand-charcoal text-white hover:bg-slate-800 active:bg-slate-900 font-bold flex items-center justify-center transition shadow-xs" onclick="updateQty(${t.id}, 1)" type="button">+</button>
                        </div>
                    </div>`;
        }).join('');
    }

    function updateQty(ticketTypeId, delta) {
        const next = (posState.quantities[ticketTypeId] || 0) + delta;
        if (next < 0) return;
        const maxLimit = posLimits?.max_group_members ?? 999;
        if (delta > 0 && totalQty() + 1 > maxLimit) {
            Swal.fire({
                icon: "warning",
                title: "Batas Maksimal",
                text: (`Maksimal ${maxLimit} tiket per transaksi.`)
            });
            return;
        }
        posState.quantities[ticketTypeId] = next;
        clearFieldErrors();
        renderTickets();
        renderCart();
    }

    function renderCart() {
        const total = totalQty();
        const autoBox = document.getElementById('auto-mode-box');
        const autoIcon = document.getElementById('auto-mode-icon');
        const autoTitle = document.getElementById('auto-mode-title');
        const autoSubtitle = document.getElementById('auto-mode-subtitle');
        const summaryBadge = document.getElementById('summary-mode-badge');
        const totalQtyDisplay = document.getElementById('total-qty-display');

        if (totalQtyDisplay) totalQtyDisplay.textContent = total;

        if (total === 0) {
            if (autoBox) autoBox.className = 'pos-mode-banner state-neutral';
            if (autoTitle) autoTitle.textContent = 'Pilih Tiket Pengunjung';
            if (autoSubtitle) autoSubtitle.textContent = '1 orang = Individual | >1 orang = Rombongan / Group';
            if (summaryBadge) {
                summaryBadge.textContent = 'INDIVIDUAL';
                summaryBadge.className = 'text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-white/20 text-white tracking-wider';
            }
        } else if (total === 1) {
            if (autoBox) autoBox.className = 'pos-mode-banner state-individual shadow-xs';
            if (autoTitle) autoTitle.textContent = 'Kategori: INDIVIDUAL (1 Tiket)';
            if (autoSubtitle) autoSubtitle.textContent = 'Tiket perorangan resmi diterbitkan';
            if (summaryBadge) {
                summaryBadge.textContent = 'INDIVIDUAL';
                summaryBadge.className = 'text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-emerald-500 text-white tracking-wider shadow-xs';
            }
        } else {
            if (autoBox) autoBox.className = 'pos-mode-banner state-group shadow-xs';
            if (autoTitle) autoTitle.textContent = `Kategori: ROMBONGAN / GROUP (${total} Orang dalam 1 Tiket)`;
            if (autoSubtitle) autoSubtitle.textContent = `${total} orang tamu akan digabung ke dalam 1 tiket rombongan`;
            if (summaryBadge) {
                summaryBadge.textContent = 'ROMBONGAN';
                summaryBadge.className = 'text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-amber-500 text-white tracking-wider shadow-xs';
            }
        }

        document.getElementById('summary-visitor-origin').textContent = `${posState.origin === 'domestik' ? 'Domestik (WNI)' : 'Mancanegara (WNA)'} (${total} Orang)`;

        const itemsEl = document.getElementById('receipt-items-list');
        itemsEl.innerHTML = '';
        let hasItems = false;
        for (const t of ticketTypes) {
            const qty = posState.quantities[t.id] || 0;
            if (!qty) continue;
            hasItems = true;
            const price = getTicketUnitPrice(t);
            itemsEl.innerHTML += `<div class="flex justify-between items-center text-xs"><div><span class="font-bold text-slate-800">${t.name}</span><span class="text-slate-400 ml-1">× ${qty}</span><p class="text-[10px] text-slate-400">@ ${rupiah(price)}</p></div><span class="font-bold text-slate-800">${rupiah(qty * price)}</span></div>`;
        }
        if (!hasItems) itemsEl.innerHTML = '<p class="text-xs text-slate-400 italic text-center py-4">Belum ada tiket yang dipilih.</p>';

        const subtotal = subtotalPrice();
        const discountAmount = Math.round(subtotal * globalDiscountPercent() / 100);
        const totalAmt = subtotal - discountAmount;
        document.getElementById('summary-subtotal').textContent = rupiah(subtotal);
        document.getElementById('summary-discount').textContent = `- ${rupiah(discountAmount)}`;
        document.getElementById('summary-total').textContent = rupiah(totalAmt);
        calculateChange();
    }

    function setPaymentMethod(method) {
        posState.payment = method;
        document.getElementById('cash-container').classList.toggle('hidden', method !== 'cash');
        document.getElementById('edc-container').classList.toggle('hidden', method !== 'edc');
        const btnCash = document.getElementById('pay-method-cash');
        const btnEdc = document.getElementById('pay-method-edc');
        if (method === 'cash') {
            btnCash.className = 'py-2 px-3 text-xs font-bold rounded-lg border-2 border-brand-red bg-brand-red text-white flex items-center justify-center gap-1.5 transition';
            btnEdc.className = 'py-2 px-3 text-xs font-bold rounded-lg border-2 border-slate-200 bg-white text-slate-700 hover:border-slate-300 flex items-center justify-center gap-1.5 transition';
        } else {
            btnEdc.className = 'py-2 px-3 text-xs font-bold rounded-lg border-2 border-brand-red bg-brand-red text-white flex items-center justify-center gap-1.5 transition';
            btnCash.className = 'py-2 px-3 text-xs font-bold rounded-lg border-2 border-slate-200 bg-white text-slate-700 hover:border-slate-300 flex items-center justify-center gap-1.5 transition';
        }
        clearFieldErrors();
    }

    function calculateChange() {
        const box = document.getElementById('change-box');
        if (!box) return;
        const received = Number(document.getElementById('cash-received').value) || 0;
        const diff = received - totalPrice();
        if (!totalPrice()) {
            box.textContent = 'Kembalian: Rp 0';
            box.className = 'p-3 rounded-lg border text-xs flex justify-between items-center bg-slate-50 border-slate-200 text-slate-600';
            return;
        }
        box.textContent = diff >= 0 ? `Kembalian: ${rupiah(diff)}` : `Uang kurang: ${rupiah(Math.abs(diff))}`;
        box.className = `p-3 rounded-lg border text-xs flex justify-between items-center ${diff >= 0 ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-800'}`;
    }

    function setExactCash() {
        document.getElementById('cash-received').value = totalPrice();
        calculateChange();
    }

    function setPresetCash(value) {
        document.getElementById('cash-received').value = value;
        calculateChange();
    }

    // --- Sumber nama perwakilan: Pengunjung atau Guide (hanya satu yang aktif) ---
    let nameSource = 'visitor';     // 'visitor' = nama pengunjung, 'guide' = nama guide
    let originalVisitorName = '';   // nama pengunjung asli, disimpan sebelum digantikan nama guide

    function setNameSource(source) {
        nameSource = source;
        // Paksa checkbox eksklusif: satu tercentang, satu lepas
        document.getElementById('name-source-visitor').checked = (source === 'visitor');
        document.getElementById('name-source-guide').checked = (source === 'guide');
        // Centang Guide otomatis buka section guide supaya guide bisa dipilih
        if (source === 'guide' && !posState.guide_enabled) setGuideEnabled(true);
        syncVisitorNameInput();
    }

    // Satu-satunya penulis input visitor-name supaya state nama tidak saling tabrakan
    function syncVisitorNameInput() {
        const input = document.getElementById('visitor-name');
        const hint = document.getElementById('visitor-name-hint');
        if (nameSource === 'guide') {
            // Mode guide: input dikunci (visual abu via CSS .input-design[readonly]), isi nama guide
            input.readOnly = true;
            if (posState.guide_name) {
                input.value = posState.guide_name;
                input.placeholder = 'Nama guide terisi otomatis';
                if (hint) hint.classList.add('hidden');
            } else {
                input.value = '';
                input.placeholder = 'Pilih guide terlebih dahulu';
                if (hint) hint.classList.remove('hidden');
            }
        } else {
            // Mode pengunjung: input terbuka kembali, isi nama pengunjung semula
            input.readOnly = false;
            input.placeholder = 'Contoh: Budi Santoso / John Doe';
            input.value = originalVisitorName;
            if (hint) hint.classList.add('hidden');
        }
        input.dispatchEvent(new Event('input'));
    }

    // Checkbox sumber nama: wajib selalu ada satu yang tercentang
    document.getElementById('name-source-visitor').addEventListener('change', e => {
        if (e.target.checked) setNameSource('visitor');
        else e.target.checked = true;
    });
    document.getElementById('name-source-guide').addEventListener('change', e => {
        if (e.target.checked) setNameSource('guide');
        else e.target.checked = true;
    });

    function setGuideEnabled(enabled) {
        posState.guide_enabled = enabled;
        const btnNo = document.getElementById('btn-guide-no');
        const btnYes = document.getElementById('btn-guide-yes');
        const dropdownContainer = document.getElementById('guide-dropdown-container');
        const summaryGuideRow = document.getElementById('summary-guide-row');
        const selectGuide = document.getElementById('select-guide');
        const btnUseGuide = document.getElementById('btn-use-guide-name');

        if (enabled) {
            btnYes.className = 'px-3 py-1 rounded text-xs font-bold transition-all bg-brand-charcoal text-white shadow-xs';
            btnNo.className = 'px-3 py-1 rounded text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
            if (dropdownContainer) dropdownContainer.classList.remove('hidden');
        } else {
            btnNo.className = 'px-3 py-1 rounded text-xs font-bold transition-all bg-brand-charcoal text-white shadow-xs';
            btnYes.className = 'px-3 py-1 rounded text-xs font-bold transition-all text-slate-600 hover:text-slate-900';
            if (dropdownContainer) dropdownContainer.classList.add('hidden');
            if (btnUseGuide) btnUseGuide.classList.add('hidden');
            if (guideChoices) {
                guideChoices.removeActiveItems();
            } else if (selectGuide) {
                selectGuide.value = '';
            }
            posState.guide_id = null;
            posState.guide_name = '';
            const selectedInfo = document.getElementById('guide-selected-info');
            if (selectedInfo) selectedInfo.classList.add('hidden');
            if (summaryGuideRow) summaryGuideRow.classList.add('hidden');
            // Guide dimatikan: sumber nama wajib kembali ke Pengunjung
            if (nameSource === 'guide') setNameSource('visitor');
        }
        clearFieldErrors();
    }

    function onGuideSelected(guideId) {
        const selectGuide = document.getElementById('select-guide');
        const summaryGuideRow = document.getElementById('summary-guide-row');
        const summaryGuideName = document.getElementById('summary-guide-name');
        const selectedInfo = document.getElementById('guide-selected-info');
        const selectedNameEl = document.getElementById('guide-selected-name');
        const btnUseGuide = document.getElementById('btn-use-guide-name');

        if (!guideId) {
            posState.guide_id = null;
            posState.guide_name = '';
            if (selectedInfo) selectedInfo.classList.add('hidden');
            if (summaryGuideRow) summaryGuideRow.classList.add('hidden');
            if (btnUseGuide) btnUseGuide.classList.add('hidden');
            // Guide dilepas: mode guide jadi kosong + hint pilih guide
            if (nameSource === 'guide') syncVisitorNameInput();
            return;
        }

        let guideName = '';
        if (selectGuide) {
            const opt = selectGuide.querySelector(`option[value="${guideId}"]`);
            if (opt) guideName = opt.dataset.name || opt.text;
        }

        posState.guide_id = guideId;
        posState.guide_name = guideName;

        if (selectedInfo && selectedNameEl) {
            selectedNameEl.textContent = guideName;
            selectedInfo.classList.remove('hidden');
        }
        if (summaryGuideRow && summaryGuideName) {
            summaryGuideName.textContent = guideName;
            summaryGuideRow.classList.remove('hidden');
        }
        if (btnUseGuide) {
            if (guideName) {
                btnUseGuide.classList.remove('hidden');
            } else {
                btnUseGuide.classList.add('hidden');
            }
        }
        // Guide terpilih: mode guide langsung isi input dengan nama guide
        if (nameSource === 'guide') syncVisitorNameInput();
        clearFieldErrors();
    }

    // ---- Modal Tambah Guide dari POS: simpan via AJAX lalu langsung pilih ----
    let posGuideModal = null;
    const posGuideModalEl = document.getElementById('posGuideModal');
    const escapeHtml = s => String(s ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    } [c]));

    function openPosGuideModal() {
        const form = document.getElementById('posGuideForm');
        form.reset();
        form.classList.remove('was-validated');
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.getElementById('ng-gender').value = '';
        document.getElementById('posGuideSubmitBtn').disabled = false;
        if (!posGuideModal) posGuideModal = bootstrap.Modal.getOrCreateInstance(posGuideModalEl);
        posGuideModal.show();
    }

    // Bersihkan tanda error saat user mengisi kolom modal
    document.getElementById('posGuideForm').querySelectorAll('input, select, textarea').forEach(field => {
        const clearError = function() {
            if (field.value && field.value.trim() !== '') field.classList.remove('is-invalid');
        };
        field.addEventListener('input', clearError);
        field.addEventListener('change', clearError);
    });

    // Submit modal via AJAX: guide baru masuk tabel guides tanpa reload halaman POS
    document.getElementById('posGuideForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const form = this;
        const submitBtn = document.getElementById('posGuideSubmitBtn');
        let hasEmpty = false;
        form.querySelectorAll('[required]').forEach(input => {
            const val = (input.value || '').trim();
            if (!val) {
                hasEmpty = true;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });
        if (hasEmpty || !form.checkValidity()) {
            form.classList.add('was-validated');
            toastr.error('Kolom tidak boleh kosong', 'Validasi Gagal', {
                timeOut: 2500,
                extendedTimeOut: 0
            });
            const firstInvalid = form.querySelector('.is-invalid, :invalid');
            if (firstInvalid) firstInvalid.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: new FormData(form)
            })
            .then(async res => {
                const data = await res.json().catch(() => null);
                if (data && data.csrf_hash) document.querySelector('meta[name="csrf-token"]').content = data.csrf_hash;

                if (res.ok && data && data.success) {
                    posGuideModal.hide();
                    addGuideToDropdown(data.data);
                    toastr.success('Guide berhasil ditambahkan dan langsung dipilih.', 'Berhasil', {
                        timeOut: 1500,
                        extendedTimeOut: 0
                    });
                    return;
                }

                if (res.status === 422 && data && data.errors) {
                    const map = {
                        name: 'ng-name',
                        phone: 'ng-phone',
                        email: 'ng-email',
                        gender: 'ng-gender',
                        languages: 'ng-languages'
                    };
                    let firstInvalid = null;
                    Object.entries(data.errors).forEach(([field, msg]) => {
                        const input = document.getElementById(map[field] || '');
                        if (input) {
                            input.classList.add('is-invalid');
                            const fb = input.parentElement.querySelector('.invalid-feedback');
                            if (fb) fb.textContent = msg;
                            if (!firstInvalid) firstInvalid = input;
                        } else {
                            showAlert(msg);
                        }
                    });
                    if (firstInvalid) firstInvalid.focus();
                    toastr.error('Periksa kembali kolom yang ditandai merah.', 'Validasi Gagal', {
                        timeOut: 2500,
                        extendedTimeOut: 0
                    });
                    return;
                }

                showAlert((data && data.message) || `Gagal menyimpan guide (HTTP ${res.status}).`);
            })
            .catch(() => showAlert('Gagal terhubung ke server. Cek koneksi dan coba lagi.'))
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan & Pilih Guide';
            });
    });

    // Tutup modal: reset form siap untuk isian berikutnya
    posGuideModalEl.addEventListener('hidden.bs.modal', function() {
        const form = document.getElementById('posGuideForm');
        form.reset();
        form.classList.remove('was-validated');
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.getElementById('ng-gender').value = '';
    });

    // Sisipkan guide baru ke dropdown POS lalu langsung pilih (native select tetap source of truth)
    function addGuideToDropdown(guide) {
        if (!guide || !guide.id) return;

        const langs = Array.isArray(guide.languages) ? guide.languages : (typeof guide.languages === 'string' && guide.languages ? JSON.parse(guide.languages) : []);
        const langText = Array.isArray(langs) && langs.length ? ' (' + langs.join(', ') + ')' : '';
        const label = '[' + guide.code + '] ' + guide.name + langText;
        const optionHtml = '<option value="' + escapeHtml(guide.id) + '" data-name="' + escapeHtml(guide.name) + '" data-code="' + escapeHtml(guide.code) + '">' + escapeHtml(label) + '</option>';

        let selectGuide = document.getElementById('select-guide');
        let freshSelect = false;
        if (!selectGuide) {
            // State kosong: bentuk markup select + info lengkap, lalu hapus warning
            const emptyState = document.getElementById('guide-empty-state');
            if (emptyState) emptyState.remove();
            document.getElementById('guide-dropdown-container').insertAdjacentHTML('beforeend',
                '<select id="select-guide" onchange="onGuideSelected(this.value)" class="input-design form-select w-full text-sm font-semibold rounded-lg border-slate-300 focus:border-brand-red focus:ring-brand-red">' +
                '<option value="">-- Pilih Guide --</option>' + optionHtml + '</select>' +
                '<p class="field-error hidden mt-1 text-xs text-rose-600" data-error="guide_id"></p>' +
                '<div id="guide-selected-info" class="mt-2 text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg p-2.5 flex items-center justify-between hidden">' +
                '<span class="font-medium">Guide terpilih: <strong id="guide-selected-name">-</strong></span>' +
                '<span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded">Tercatat di Struk</span>' +
                '</div>');
            selectGuide = document.getElementById('select-guide');
            freshSelect = true;
            initGuideSearch();
        } else {
            selectGuide.insertAdjacentHTML('beforeend', optionHtml);
        }

        const value = String(guide.id);
        if (guideChoices) {
            // Choices tidak mengamati perubahan native select: daftar widget perlu ditambah manual (append)
            if (!freshSelect) guideChoices.setChoices([{
                value: value,
                label: label,
                selected: true
            }], 'value', 'label', false);
            guideChoices.setChoiceByValue(value);
        } else {
            selectGuide.value = value;
        }
        onGuideSelected(value);
    }

    function resetTransaction() {
        // Kembalikan sumber nama ke Pengunjung dan kosongkan nama asli tersimpan
        originalVisitorName = '';
        setNameSource('visitor');
        setGuideEnabled(false);
        const btnUseGuide = document.getElementById('btn-use-guide-name');
        if (btnUseGuide) btnUseGuide.classList.add('hidden');
        if (showTimes && showTimes.session_1) setShowTime(showTimes.session_1, 1);
        document.getElementById('visitor-name').value = '';
        document.getElementById('visitor-city').value = '';
        document.getElementById('visitor-phone').value = '';
        document.getElementById('visitor-address').value = '';
        document.getElementById('visitor-country').value = 'Australia';
        document.getElementById('cash-received').value = '';
        document.getElementById('discount_given').value = '';
        document.getElementById('edc-ref').value = '';
        if (edcBankChoices) edcBankChoices.removeActiveItems();
        document.getElementById('edc-bank').value = '';
        Object.keys(posState.quantities).forEach(k => posState.quantities[k] = 0);
        document.getElementById('summary-visitor-name').textContent = '- Belum Diisi -';
        document.getElementById('trx-id').textContent = '-';
        clearFieldErrors();
        renderTickets();
        renderCart();
    }

    function setSubmitLoading(loading) {
        const btn = document.getElementById('btn-submit-order');
        const spinner = document.getElementById('btn-submit-spinner');
        const label = document.getElementById('btn-submit-label');
        btn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        label.textContent = loading ? 'MEMPROSES...' : 'BAYAR & CETAK TIKET';
    }

    async function processOrder() {
        clearFieldErrors();

        // Nama efektif: mode guide pakai nama guide (fallback), mode pengunjung pakai isi input
        const inputName = document.getElementById('visitor-name');
        let customerName;
        if (nameSource === 'guide') {
            customerName = (posState.guide_name || '').trim();
            if (!customerName) {
                setFieldError('customer_name', 'Pilih guide terlebih dahulu untuk mengisi nama.');
                document.getElementById('select-guide')?.focus?.();
                return;
            }
        } else {
            customerName = inputName.value.trim();
            if (!customerName) {
                setFieldError('customer_name', 'Nama pengunjung wajib diisi.');
                inputName.focus();
                return;
            }
        }
        if (customerName.length < 3) {
            setFieldError('customer_name', 'Minimal 3 karakter.');
            return;
        }

        const qty = totalQty();
        if (qty < 1) {
            setFieldError('ticket_items', 'Pilih minimal satu tiket pengunjung.');
            return;
        }
        const maxLimit = posLimits?.max_group_members ?? 999;
        if (qty > maxLimit) {
            setFieldError('ticket_items', `Maksimal ${maxLimit} tiket per transaksi.`);
            return;
        }

        const originType = posState.origin === 'domestik' ? 'domestic' : 'international';
        const origin = posState.origin === 'domestik' ? document.getElementById('visitor-city').value.trim() : document.getElementById('visitor-country').value;
        if (!origin) {
            setFieldError('origin', posState.origin === 'domestik' ? 'Kota asal wajib diisi.' : 'Negara asal wajib dipilih.');
            return;
        }

        const phoneRaw = document.getElementById('visitor-phone').value.trim();
        const address = document.getElementById('visitor-address').value.trim();
        const ticketCategory = qty > 1 ? 'group' : 'individual';
        const paymentMethod = posState.payment === 'edc' ? 'debit' : 'cash';

        if (paymentMethod === 'cash') {
            const cashVal = document.getElementById('cash-received').value;
            if (cashVal === '' || cashVal === null) {
                setFieldError('cash_paid', 'Nominal uang diterima wajib diisi.');
                return;
            }
            if (Number(cashVal) < totalPrice()) {
                setFieldError('cash_paid', `Uang kurang ${rupiah(totalPrice() - Number(cashVal))}.`);
                return;
            }
        }
        if (paymentMethod === 'debit') {
            if (!document.getElementById('edc-bank').value) {
                setFieldError('bank_id', 'Bank EDC wajib dipilih.');
                return;
            }
            if (!document.getElementById('edc-ref').value.trim()) {
                setFieldError('payment_reference', 'Nomor referensi EDC wajib diisi.');
                return;
            }
        }

        if (posState.guide_enabled && !posState.guide_id) {
            setFieldError('guide_id', 'Silakan pilih pemandu wisata atau pilih Tidak jika tidak menggunakan guide.');
            return;
        }

        const ticketItems = [];
        for (const t of ticketTypes) {
            const q = posState.quantities[t.id] || 0;
            if (q > 0) ticketItems.push({
                ticket_type_id: t.id,
                qty: q
            });
        }
        if (!ticketItems.length) {
            setFieldError('ticket_items', 'Pilih minimal satu jenis tiket.');
            return;
        }

        const payload = new URLSearchParams();
        payload.append(csrfName, getCsrfToken());
        payload.append('customer_name', customerName);
        payload.append('origin_type', originType);
        payload.append('origin', origin);
        payload.append('phone', phoneRaw);
        payload.append('address', address);
        payload.append('show_time', posState.show_time || '');
        payload.append('ticket_category', ticketCategory);
        payload.append('payment_method', paymentMethod);
        if (paymentMethod === 'cash') payload.append('cash_paid', document.getElementById('cash-received').value);
        if (paymentMethod === 'debit') {
            payload.append('payment_reference', document.getElementById('edc-ref').value.trim());
            payload.append('bank_id', document.getElementById('edc-bank').value);
        }
        payload.append('discount_percent', document.getElementById('discount_given').value || '0');
        if (posState.guide_enabled && posState.guide_id) {
            payload.append('guide_id', posState.guide_id);
        }
        ticketItems.forEach((item, idx) => {
            payload.append(`ticket_items[${idx}][ticket_type_id]`, item.ticket_type_id);
            payload.append(`ticket_items[${idx}][qty]`, item.qty);
        });

        setSubmitLoading(true);
        try {
            const res = await fetch("<?= base_url('admin/pos/store') ?>", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: payload
            });

            const csrfHeader = res.headers.get('X-CSRF-TOKEN') || res.headers.get('X-CSRF-HASH');
            if (csrfHeader) document.querySelector('meta[name="csrf-token"]').content = csrfHeader;

            let data = null;
            try {
                data = await res.json();
            } catch (_) {}

            const newToken = data && (data.csrf_token || data.csrf_hash || data.token);
            if (newToken) document.querySelector('meta[name="csrf-token"]').content = newToken;

            if (res.ok && data && data.success) {
                const trxId = data.data?.transaction?.id;
                const inv = data.data?.transaction?.invoice_code || '-';
                toastr.success(`Transaksi berhasil! Invoice: ${inv}. Mengalihkan ke halaman cetak...`, 'Pembayaran Sukses', {
                    timeOut: 1500,
                    extendedTimeOut: 0
                });
                setTimeout(() => {
                    if (trxId) {
                        window.location.href = "<?= base_url('admin/pos/receipt') ?>/" + trxId;
                    } else {
                        window.location.href = "<?= base_url('admin/pos') ?>?success=" + encodeURIComponent(inv);
                    }
                }, 800);
                return;
            }

            if (res.status === 422 && data && data.errors) {
                showFieldErrors(data.errors);
                const first = document.querySelector('.field-error:not(.hidden)');
                if (first) first.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                return;
            }

            if (data && data.errors) {
                showFieldErrors(data.errors);
                return;
            }

            showAlert(data?.message || `Gagal memproses transaksi (HTTP ${res.status}).`, 'error');
        } catch (err) {
            showAlert('Gagal terhubung ke server. Cek koneksi dan coba lagi.', 'error');
        } finally {
            setSubmitLoading(false);
        }
    }

    document.getElementById('visitor-name').addEventListener('input', e => {
        // Simpan nama asli pengunjung hanya saat mode Pengunjung (mode guide readonly, tidak menimpa)
        if (nameSource === 'visitor' && !e.target.readOnly) originalVisitorName = e.target.value;
        document.getElementById('summary-visitor-name').textContent = e.target.value || '- Belum Diisi -';
        const el = document.querySelector('[data-error="customer_name"]');
        if (el) {
            el.textContent = '';
            el.classList.add('hidden');
        }
        e.target.classList.remove('border-rose-400', 'ring-rose-400');
    });
    ['visitor-city', 'visitor-phone', 'visitor-address', 'edc-ref'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', clearFieldErrors);
    });
    document.getElementById('cash-received').addEventListener('input', () => {
        calculateChange();
        clearFieldErrors();
    });
    document.getElementById('visitor-country').addEventListener('change', clearFieldErrors);
    document.getElementById('edc-bank').addEventListener('change', clearFieldErrors);
    document.getElementById('discount_given').addEventListener('input', () => {
        renderCart();
        calculateChange();
    });

    // ---- Searchable dropdown Bank EDC (Choices.js) ----
    let edcBankChoices = null;

    function initBankSearch() {
        const el = document.getElementById('edc-bank');
        if (!el || !window.Choices || edcBankChoices) return;

        edcBankChoices = new window.Choices(el, {
            searchEnabled: true,
            searchPlaceholderValue: 'Cari nama atau kode bank...',
            placeholder: true,
            placeholderValue: '-- Pilih Bank --',
            noResultsText: 'Bank tidak ditemukan',
            noChoicesText: 'Belum ada bank aktif',
            itemSelectText: '',
            shouldSort: false,
            allowHTML: false
        });

        // Bersihkan pesan error saat dropdown dibuka atau bank dipilih
        edcBankChoices.containerOuter.element.addEventListener('click', clearFieldErrors);
        edcBankChoices.containerOuter.element.addEventListener('change', clearFieldErrors);
    }

    // ---- Searchable dropdown Guide (Choices.js) ----
    let guideChoices = null;

    function initGuideSearch() {
        const el = document.getElementById('select-guide');
        if (!el || !window.Choices || guideChoices) return;

        guideChoices = new window.Choices(el, {
            searchEnabled: true,
            searchPlaceholderValue: 'Cari nama atau kode guide...',
            placeholder: true,
            placeholderValue: '-- Pilih Guide --',
            noResultsText: 'Guide tidak ditemukan',
            noChoicesText: 'Belum ada guide aktif',
            itemSelectText: '',
            shouldSort: false,
            allowHTML: false
        });

        guideChoices.passedElement.element.addEventListener('change', function(e) {
            onGuideSelected(e.detail.value);
        });
    }

    window.addEventListener('load', () => {
        initBankSearch();
        initGuideSearch();
    });

    (function handleSuccessParam() {
        const inv = new URLSearchParams(window.location.search).get('success');
        if (inv) {
            document.getElementById('trx-id').textContent = inv;
            showAlert(`Transaksi terakhir berhasil! Invoice: ${inv}`, 'success');
        }
    })();

    renderTickets();
    renderCart();
    setOrigin('domestik');
    setPaymentMethod('cash');
    renderTickets();
    renderCart();
</script>
<?= $this->endSection() ?>