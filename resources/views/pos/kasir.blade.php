@extends('pos.layout')

@section('content')
<div class="pos-layout flex-1 flex relative h-[calc(100vh-theme(spacing.16))] overflow-hidden" x-data="posApp()" x-effect="$el.closest('main').classList.toggle('payment-modal-open', showPaymentModal || showSuccessModal || showRemovalPinModal)">
    <!-- Bagian Produk (Kiri) -->
    <div class="pos-products flex-1 flex flex-col h-full min-w-0 bg-slate-50">
        <div class="pos-mobile-title hidden">
            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-blue-600">Point of Sale</p>
            <h1 class="mt-1 text-xl font-bold text-slate-900">Pilih produk</h1>
        </div>

        <!-- Header & Pencarian -->
        <div class="pos-search-panel p-4 bg-white shadow-lg shadow-slate-200/50 flex flex-col gap-4 z-10 relative border border-slate-200 rounded-2xl mx-4 mt-4 mb-2">
            <div class="flex gap-3">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" x-model="search" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>

            <form class="flex gap-2" @submit.prevent="addProductByCode()">
                <div class="relative min-w-0 flex-1">
                    <i data-lucide="scan-line" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" x-model="productCodeInput" @input="productCodeMessage = ''" @keydown.enter.prevent="addProductByCode()" placeholder="Ketik / scan kode produk" aria-label="Kode produk atau barcode" autocomplete="off" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <button type="submit" class="flex shrink-0 items-center gap-1.5 rounded-xl bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah</span>
                </button>
            </form>
            <p x-show="productCodeMessage" x-cloak role="status" aria-live="polite" class="text-xs font-medium" :class="productCodeMessageType === 'error' ? 'text-red-600' : 'text-emerald-600'" x-text="productCodeMessage"></p>

            <!-- Filter Kategori Pill -->
            <div class="flex gap-2 overflow-x-auto whitespace-nowrap custom-scrollbar pb-1">
                <button @click="kategoriFilter = 0" :class="{'bg-blue-600 text-white': kategoriFilter === 0, 'bg-slate-100 text-slate-600 hover:bg-slate-200': kategoriFilter !== 0}" class="px-5 py-1.5 rounded-full text-sm font-semibold transition">Semua</button>
                @foreach($kategoris as $k)
                <button @click="kategoriFilter = {{ $k->id }}" :class="{'bg-blue-600 text-white': kategoriFilter === {{ $k->id }}, 'bg-slate-100 text-slate-600 hover:bg-slate-200': kategoriFilter !== {{ $k->id }}}" class="px-5 py-1.5 rounded-full text-sm font-semibold transition">{{ $k->nama }}</button>
                @endforeach
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="pos-product-list flex-1 overflow-y-auto px-4 pb-4 pt-2 custom-scrollbar">
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                <template x-for="p in filteredProduks" :key="p.id">
                    <div @click="addToCart(p)" class="bg-white rounded-2xl border border-slate-200 shadow-md shadow-slate-200/50 hover:-translate-y-1 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-200/50 transition-all duration-300 cursor-pointer flex flex-col group overflow-hidden relative">
                        
                        <!-- Badge Menipis -->
                        <template x-if="p.stok <= p.min_stok">
                            <div class="absolute top-2 left-2 z-10 bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-1 rounded flex items-center gap-1 shadow-sm border border-amber-200">
                                <i data-lucide="alert-triangle" class="w-3 h-3"></i> Menipis
                            </div>
                        </template>

                        <!-- Badge Qty di Keranjang -->
                        <template x-if="getCartQty(p.id) > 0">
                            <div class="absolute top-2 right-2 z-10 bg-blue-600 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow-md shadow-blue-600/30" x-text="getCartQty(p.id)">
                            </div>
                        </template>

                        <!-- Cover Image -->
                        <div class="aspect-[4/3] bg-slate-100 w-full overflow-hidden relative">
                            <template x-if="p.foto">
                                <img :src="`/storage/${p.foto}`" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </template>
                            <template x-if="!p.foto">
                                <div class="w-full h-full flex items-center justify-center text-slate-300 group-hover:scale-105 transition duration-300">
                                    <i data-lucide="package" class="w-12 h-12"></i>
                                </div>
                            </template>
                        </div>

                        <!-- Info Produk -->
                        <div class="p-3 flex flex-col flex-1">
                            <span class="pos-product-category" x-text="kategoriNama(p.kategori_id)"></span>
                            <h3 class="text-sm font-bold text-slate-800 leading-tight mb-1 line-clamp-2" x-text="p.nama"></h3>
                            <div class="mt-auto flex items-end justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-blue-600 font-bold" x-text="formatRp(p.harga)"></div>
                                    <div class="text-xs text-slate-500 mt-1 font-medium" x-text="'Stok: ' + p.stok"></div>
                                </div>
                                <button type="button" @click.stop="addToCart(p)" :aria-label="`Tambah ${p.nama} ke keranjang`" class="pos-product-add hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm transition hover:bg-blue-700">
                                    <i data-lucide="plus" class="h-5 w-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
                <div x-show="filteredProduks.length === 0" class="col-span-full py-12 text-center text-slate-400">
                    Tidak ada produk ditemukan.
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Keranjang (Kanan) -->
    <div class="pos-cart-panel w-96 bg-white flex flex-col z-20 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.15)] shrink-0 border border-slate-200 my-4 mr-5 ml-2 rounded-3xl overflow-hidden" :class="{ 'is-open': showMobileCart }" style="height: calc(100% - 2rem);">
        <!-- Header Keranjang -->
        <div class="px-5 py-4 border-b border-blue-500 bg-blue-600 text-white flex items-center justify-between">
            <h2 class="font-bold flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> 
                Keranjang <span class="bg-blue-500 w-6 h-6 flex items-center justify-center rounded-full text-xs font-bold" x-text="cartItemCount"></span>
            </h2>
            <button @click="requestCartRemoval({ type: 'clear' })" x-show="cart.length > 0" class="text-blue-200 hover:text-white text-xs font-semibold transition">Kosongkan</button>
        </div>

        <!-- Isi Keranjang -->
        <div class="flex-1 overflow-y-auto p-4 bg-slate-50 custom-scrollbar">
            <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-slate-400 space-y-3">
                <i data-lucide="shopping-cart" class="w-16 h-16 opacity-20"></i>
                <p class="font-medium text-sm text-slate-500">Belum ada pesanan</p>
            </div>

            <div class="space-y-4">
                <template x-for="item in cart" :key="item.id">
                    <div class="bg-white p-3 rounded-xl shadow-md shadow-slate-200/50 border border-slate-100 flex items-center gap-3">
                        <div class="w-12 h-12 bg-slate-100 rounded-lg overflow-hidden shrink-0 border border-slate-200">
                            <template x-if="item.foto">
                                <img :src="`/storage/${item.foto}`" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!item.foto">
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <i data-lucide="package" class="w-5 h-5"></i>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-slate-800 line-clamp-2 leading-tight" x-text="item.nama"></h4>
                            <p class="text-blue-600 font-bold text-xs mt-1" x-text="formatRp(item.harga)"></p>
                        </div>
                        <div class="flex items-center gap-1 bg-slate-50 p-1 rounded-lg border border-slate-200">
                            <button @click="requestCartRemoval({ type: 'decrease', id: item.id })" aria-label="Kurangi jumlah produk" class="w-7 h-7 bg-white rounded flex items-center justify-center shadow-sm text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-bold">-</button>
                            <span class="w-6 text-center text-sm font-bold text-slate-700" x-text="item.qty"></span>
                            <button @click="updateQty(item.id, 1)" class="w-7 h-7 bg-white rounded flex items-center justify-center shadow-sm text-slate-600 hover:text-blue-600 hover:bg-slate-50 font-bold">+</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Footer Checkout -->
        <div class="p-5 border-t border-slate-200 bg-white shadow-[0_-10px_20px_-15px_rgba(0,0,0,0.1)]">
            <div class="flex justify-between items-center mb-4">
                <span class="text-slate-500 font-medium text-sm" x-text="`Total (${cartItemCount} item)`"></span>
                <span class="font-bold text-2xl text-slate-800" x-text="formatRp(subtotal)"></span>
            </div>
            <button @click="openPaymentModal()" :disabled="cart.length === 0" class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white py-3.5 rounded-xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-blue-600/30 transition">
                <i data-lucide="credit-card" class="w-5 h-5"></i> Bayar
            </button>
        </div>
    </div>

    <!-- Modal Otorisasi Pengurangan Keranjang -->
    <div x-show="showRemovalPinModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" style="display: none;" x-transition>
        <div @click.away="closeRemovalPinModal()" class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-2xl">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="font-bold text-lg text-slate-800">Konfirmasi dengan PIN</h3>
                    <p class="mt-1 text-sm text-slate-500" x-text="pendingCartAction?.type === 'clear' ? 'Masukkan PIN admin untuk mengosongkan keranjang.' : 'Masukkan PIN admin untuk mengurangi atau menghapus produk.'"></p>
                </div>
                <button type="button" @click="closeRemovalPinModal()" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100" aria-label="Tutup">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <form @submit.prevent="confirmCartRemoval()">
                <label for="cartRemovalPin" class="mb-1 block text-sm font-semibold text-slate-700">PIN Admin</label>
                <input id="cartRemovalPin" type="password" x-model="removalPin" inputmode="numeric" pattern="[0-9]{4,12}" minlength="4" maxlength="12" autocomplete="off" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-center text-lg tracking-[0.3em] focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <p x-show="removalPinError" x-cloak role="alert" class="mt-2 text-sm text-red-600" x-text="removalPinError"></p>
                <div class="mt-5 flex gap-3">
                    <button type="button" @click="closeRemovalPinModal()" :disabled="removalPinLoading" class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 disabled:opacity-50">Batal</button>
                    <button type="submit" :disabled="removalPinLoading || removalPin.length < 4" class="flex-1 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                        <span x-text="removalPinLoading ? 'Memeriksa...' : 'Konfirmasi'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <button type="button" class="pos-mobile-cart-trigger hidden" :class="{ 'is-hidden': showMobileCart }" @click="showMobileCart = true">
        <span class="pos-mobile-cart-icon">
            <i data-lucide="shopping-bag" class="h-5 w-5"></i>
        </span>
        <span class="pos-mobile-cart-summary">
            <span class="text-[10px] font-medium text-slate-300">Total pesanan (<span x-text="cartItemCount"></span>)</span>
            <span class="truncate text-sm font-bold" x-text="formatRp(subtotal)"></span>
        </span>
        <span class="pos-mobile-cart-action">Lihat</span>
    </button>
    <div x-show="showMobileCart" @click="showMobileCart = false" class="pos-mobile-cart-backdrop" style="display: none;"></div>

    <!-- Modal Pembayaran -->
    <div x-show="showPaymentModal" class="payment-modal-overlay fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4" style="display: none;" x-transition>
        <div @click.away="closePaymentModal()" class="payment-modal-card bg-white w-full max-w-md rounded-2xl shadow-2xl flex flex-col max-h-[95vh]">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white rounded-t-2xl">
                <h3 class="font-bold text-lg text-slate-800">Pembayaran</h3>
                <button @click="closePaymentModal()" class="text-slate-400 hover:bg-slate-100 w-8 h-8 rounded-full flex items-center justify-center transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <div class="payment-modal-scroll p-5 flex-1 min-h-0 overflow-y-auto space-y-5 custom-scrollbar">
                
                <!-- Tab Metode Pembayaran -->
                <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 rounded-xl">
                    <button @click="metode = 'cash'; updateBayarDefault();" :class="metode === 'cash' ? 'bg-white text-blue-600 shadow-sm border border-slate-200' : 'text-slate-500 hover:text-slate-700'" class="py-2.5 rounded-lg text-sm font-bold flex flex-col items-center justify-center gap-1 transition">
                        <i data-lucide="banknote" class="w-5 h-5"></i> Cash
                    </button>
                    <button @click="metode = 'qris'; bayar = totalAkhir;" :class="metode === 'qris' ? 'bg-white text-blue-600 shadow-sm border border-slate-200' : 'text-slate-500 hover:text-slate-700'" class="py-2.5 rounded-lg text-sm font-bold flex flex-col items-center justify-center gap-1 transition">
                        <i data-lucide="qr-code" class="w-5 h-5"></i> QRIS
                    </button>
                    <button @click="metode = 'transfer'; bayar = totalAkhir;" :class="metode === 'transfer' ? 'bg-white text-blue-600 shadow-sm border border-slate-200' : 'text-slate-500 hover:text-slate-700'" class="py-2.5 rounded-lg text-sm font-bold flex flex-col items-center justify-center gap-1 transition">
                        <i data-lucide="credit-card" class="w-5 h-5"></i> Transfer
                    </button>
                </div>

                <!-- Ringkasan Belanja -->
                <div class="space-y-1.5 text-xs text-slate-600">
                    <template x-for="item in cart" :key="item.id">
                        <div class="flex justify-between">
                            <span class="truncate pr-4" x-text="`${item.nama} ×${item.qty}`"></span>
                            <span class="font-medium shrink-0" x-text="formatRp(item.harga * item.qty)"></span>
                        </div>
                    </template>
                    <div class="border-t border-slate-100 pt-2 flex justify-between font-semibold mt-2 text-sm text-slate-500">
                        <span>Subtotal</span>
                        <span x-text="formatRp(subtotal)"></span>
                    </div>
                    <div class="flex justify-between font-bold text-blue-600 text-lg pt-1">
                        <span>Total Bayar</span>
                        <span x-text="formatRp(totalAkhir)"></span>
                    </div>
                </div>

                <!-- Diskon -->
                <div class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div class="flex justify-between items-center">
                        <label class="text-sm font-bold text-slate-800">Diskon</label>
                        <div class="flex bg-slate-200 p-0.5 rounded-lg">
                            <button @click="diskonTipe = 'persen'" :class="diskonTipe === 'persen' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1 text-xs font-bold rounded-md transition">%</button>
                            <button @click="diskonTipe = 'nominal'" :class="diskonTipe === 'nominal' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-3 py-1 text-xs font-bold rounded-md transition">Rp</button>
                        </div>
                    </div>
                    
                    <div x-show="diskonTipe === 'persen'" class="space-y-3">
                        <div class="grid grid-cols-6 gap-1.5">
                            <button type="button" @click="setDiskonPersen(5)" class="py-1.5 border border-slate-200 rounded text-xs font-semibold hover:bg-blue-50 bg-white transition">5%</button>
                            <button type="button" @click="setDiskonPersen(10)" class="py-1.5 border border-slate-200 rounded text-xs font-semibold hover:bg-blue-50 bg-white transition">10%</button>
                            <button type="button" @click="setDiskonPersen(15)" class="py-1.5 border border-slate-200 rounded text-xs font-semibold hover:bg-blue-50 bg-white transition">15%</button>
                            <button type="button" @click="setDiskonPersen(20)" class="py-1.5 border border-slate-200 rounded text-xs font-semibold hover:bg-blue-50 bg-white transition">20%</button>
                            <button type="button" @click="setDiskonPersen(25)" class="py-1.5 border border-slate-200 rounded text-xs font-semibold hover:bg-blue-50 bg-white transition">25%</button>
                            <button type="button" @click="diskonPersen = ''; diskonNominal = '';" class="py-1.5 border border-red-200 text-red-600 rounded text-xs font-semibold hover:bg-red-50 bg-white transition">Reset</button>
                        </div>
                        <div class="relative">
                            <input type="number" x-model.number="diskonPersen" placeholder="Atau ketik persen (0-100)" class="w-full pl-4 pr-8 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white shadow-sm">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-bold">%</span>
                        </div>
                    </div>

                    <div x-show="diskonTipe === 'nominal'" class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm font-semibold">Rp</span>
                        <input type="text" :value="formatInput(diskonNominal)" @input="diskonNominal = parseInput($event.target.value)" placeholder="Ketik nominal diskon" class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white shadow-sm">
                    </div>
                </div>

                <!-- Konten Mode Cash -->
                <div x-show="metode === 'cash'" class="space-y-3 pt-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Nominal Pembayaran</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-lg font-bold">Rp</span>
                        <input type="text" :value="formatInput(bayar)" @input="bayar = parseInput($event.target.value)" class="w-full pl-12 pr-4 py-3 text-xl font-bold border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 mt-3">
                        <template x-for="sug in suggestedAmounts" :key="sug">
                            <button @click="bayar = sug" class="py-2.5 border border-slate-200 bg-white hover:bg-slate-50 rounded-lg text-sm font-bold text-slate-700 transition shadow-sm" x-text="formatRp(sug)"></button>
                        </template>
                    </div>

                    <div x-show="kembalian >= 0 && bayar > 0" class="mt-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex justify-between font-bold text-lg">
                        <span>Kembali</span>
                        <span x-text="formatRp(kembalian)"></span>
                    </div>
                    <div x-show="kembalian < 0 && bayar > 0" class="mt-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm font-medium text-center">
                        Nominal kurang Rp <span x-text="formatRp(Math.abs(kembalian)).replace('Rp ', '')"></span>
                    </div>
                </div>

                <!-- Konten Mode QRIS -->
                <div x-show="metode === 'qris'" class="pt-4 pb-2 border border-slate-200 rounded-xl flex flex-col items-center justify-center bg-slate-50 shadow-sm">
                    @if(isset($pengaturan) && $pengaturan->qris_image)
                    <div class="w-48 h-48 border border-slate-200 rounded-xl overflow-hidden mb-4 shadow-sm bg-white p-2">
                        <img src="{{ asset('storage/' . $pengaturan->qris_image) }}" alt="QRIS" class="w-full h-full object-contain">
                    </div>
                    @else
                    <div class="w-48 h-48 bg-white border border-slate-200 rounded-xl flex items-center justify-center p-2 mb-4 relative overflow-hidden shadow-sm">
                        <!-- Simulated QR Code visual -->
                        <div class="grid grid-cols-3 grid-rows-3 gap-1 w-full h-full p-2">
                            <div class="bg-slate-800 rounded-tl-lg"></div><div class="bg-slate-200"></div><div class="bg-slate-800 rounded-tr-lg"></div>
                            <div class="bg-slate-100"></div><div class="bg-slate-800 rounded-lg"></div><div class="bg-slate-300"></div>
                            <div class="bg-slate-800 rounded-bl-lg"></div><div class="bg-slate-300"></div><div class="bg-slate-800 rounded-br-lg"></div>
                        </div>
                        <div class="absolute inset-0 bg-white/30 backdrop-blur-[1px] flex items-center justify-center">
                            <i data-lucide="scan-line" class="w-16 h-16 text-slate-800/80 drop-shadow-md"></i>
                        </div>
                    </div>
                    @endif
                    <p class="text-slate-500 text-sm mb-1">Scan QR Code untuk membayar</p>
                    <p class="text-blue-600 font-bold text-xl" x-text="formatRp(totalAkhir)"></p>
                </div>

                <!-- Konten Mode Transfer -->
                <div x-show="metode === 'transfer'" class="pt-6 pb-6 border border-slate-200 rounded-xl flex flex-col items-center justify-center bg-slate-50 shadow-sm space-y-2">
                    <p class="text-slate-500 text-sm">Transfer ke rekening</p>
                    <p class="font-bold text-slate-800 text-lg tracking-wide">{{ isset($pengaturan) ? $pengaturan->bank_nama . ' — ' . $pengaturan->bank_rekening : 'BCA — 4521 8899 0012' }}</p>
                    <p class="text-sm text-slate-500">a.n. {{ isset($pengaturan) ? $pengaturan->bank_atas_nama : 'Raket Murah Jogja' }}</p>
                    <div class="w-full border-t border-dashed border-slate-300 my-2"></div>
                    <p class="text-blue-600 font-bold text-xl mt-2" x-text="formatRp(totalAkhir)"></p>
                </div>

            </div>

            <!-- Footer Modal Pembayaran -->
            <div class="payment-modal-footer p-4 border-t border-slate-100 bg-white rounded-b-2xl flex shrink-0 gap-3 shadow-[0_-10px_20px_-15px_rgba(0,0,0,0.05)] z-10">
                <button @click="closePaymentModal()" class="flex-1 px-4 py-3 border border-slate-200 text-slate-600 bg-white hover:bg-slate-50 rounded-xl font-bold transition text-sm">Batal</button>
                <button @click="processPayment()" :disabled="!isReadyToPay" class="flex-[1.5] px-4 py-3 bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white rounded-xl font-bold shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2 text-sm">
                    <i data-lucide="check-circle" class="w-4 h-4"></i> Konfirmasi Bayar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Transaksi Berhasil (Struk) -->
    <div id="receiptModal" x-show="showSuccessModal" class="fixed inset-0 z-[200] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden relative">
            <button @click="resetPOS()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 transition z-10 bg-white/80 rounded-full p-1"><i data-lucide="x" class="w-5 h-5"></i></button>
            
            <div class="pt-10 pb-6 px-6 flex flex-col items-center border-b border-dashed border-slate-300 bg-white relative">
                <!-- Ornamen bergerigi (struk) dihilangkan agar lebih clean dan mirip Figma -->
                <div class="w-16 h-16 bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mb-4">
                    <i data-lucide="check" class="w-8 h-8 stroke-[3]"></i>
                </div>
                <h2 class="font-bold text-xl text-slate-800">Pembayaran Berhasil</h2>
                <p class="text-slate-400 text-sm mt-1 uppercase tracking-wider" x-text="trxId"></p>
            </div>

            <!-- Area Struk -->
            <div class="px-6 pt-6 pb-4 bg-slate-50 flex-1 overflow-y-auto custom-scrollbar border border-slate-200 m-6 rounded-xl relative" id="receiptArea">
                <div class="text-center mb-6">
                    @if(isset($pengaturan) && $pengaturan->logo)
                    <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="Logo" class="w-12 h-12 mx-auto mb-2 object-cover rounded">
                    @endif
                    <h3 class="font-black text-slate-800 tracking-widest uppercase text-base">{{ isset($pengaturan) ? $pengaturan->nama_toko : 'RAKET MURAH JOGJA' }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ isset($pengaturan) ? $pengaturan->alamat_toko : 'Jl. Olahraga No. 88, Bandung' }}</p>
                    @if(isset($pengaturan) && $pengaturan->email_toko)
                    <p class="text-xs text-slate-500">{{ $pengaturan->email_toko }}</p>
                    @endif
                    <p class="text-xs text-slate-500">{{ isset($pengaturan) ? $pengaturan->no_telp : '081234567890' }}</p>
                    <div class="w-full border-t border-dashed border-slate-300 mt-4"></div>
                </div>

                <div class="flex justify-between text-xs text-slate-500 font-mono mb-4">
                    <div class="flex flex-col gap-1">
                        <span>Tgl:</span>
                        <span>Kasir:</span>
                    </div>
                    <div class="flex flex-col gap-1 text-right text-slate-800 font-bold">
                        <span x-text="trxDate"></span>
                        <span x-text="completedKasir"></span>
                    </div>
                </div>

                <div class="space-y-4 font-mono text-xs">
                    <template x-for="item in completedCart" :key="item.id">
                        <div>
                            <div class="text-slate-800 font-bold truncate" x-text="item.nama"></div>
                            <div class="flex justify-between text-slate-500 mt-1">
                                <span x-text="`${item.qty} x ${formatRp(item.harga)}`"></span>
                                <span class="font-bold text-slate-800" x-text="formatRp(item.qty * item.harga)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="w-full border-t border-dashed border-slate-300 my-4"></div>

                <div class="space-y-2 font-mono text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span x-text="formatRp(completedSubtotal)"></span>
                    </div>
                    <div x-show="completedDiskon > 0" class="flex justify-between text-red-500 font-bold">
                        <span>Diskon</span>
                        <span x-text="'-' + formatRp(completedDiskon)"></span>
                    </div>
                    <div class="flex justify-between font-black text-base text-slate-800 mt-2 pt-2 border-t border-slate-200">
                        <span>TOTAL BAYAR</span>
                        <span x-text="formatRp(completedTotal)"></span>
                    </div>
                    
                    <div class="flex justify-between text-slate-500 mt-4">
                        <span>Metode</span>
                        <span class="uppercase font-bold" x-text="completedMetode"></span>
                    </div>

                    <!-- Rincian Cash jika metode cash -->
                    <template x-if="completedMetode === 'cash'">
                        <div>
                            <div class="flex justify-between text-slate-500 mt-1">
                                <span>Tunai</span>
                                <span x-text="formatRp(completedBayar)"></span>
                            </div>
                            <div class="flex justify-between text-slate-500 mt-1">
                                <span>Kembali</span>
                                <span x-text="formatRp(completedKembalian)"></span>
                            </div>
                        </div>
                    </template>
                </div>
                
                <div class="w-full border-t border-dashed border-slate-300 mt-6 mb-4"></div>
                <p class="text-center text-[10px] text-slate-400 font-mono">{{ isset($pengaturan) ? $pengaturan->footer_struk : 'Terima kasih atas kunjungan Anda!' }}</p>
            </div>

            <!-- Footer Modal Berhasil -->
            <div class="p-4 bg-white flex gap-3 shadow-[0_-10px_20px_-15px_rgba(0,0,0,0.05)] z-10 border-t border-slate-100">
                <button @click="resetPOS()" class="flex-1 px-4 py-3 border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 rounded-xl font-bold transition text-sm">
                    Transaksi Baru
                </button>
                <button @click="printReceipt()" class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2 text-sm">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>

<style>
@media screen and (max-width: 767px) {
    body.cashier-tablet-layout > main.payment-modal-open {
        z-index: 60 !important;
    }

    .payment-modal-overlay {
        padding: 0.75rem 0.75rem calc(4.75rem + env(safe-area-inset-bottom)) !important;
    }

    .payment-modal-card {
        max-height: calc(100vh - 5.5rem - env(safe-area-inset-bottom)) !important;
        max-height: calc(100dvh - 5.5rem - env(safe-area-inset-bottom)) !important;
    }

    .payment-modal-scroll {
        overscroll-behavior: contain;
    }

    .payment-modal-footer {
        padding-bottom: calc(1rem + env(safe-area-inset-bottom)) !important;
    }

    body {
        display: block !important;
        width: 100%;
        min-width: 0;
        height: auto !important;
        min-height: 100dvh;
        overflow-x: hidden !important;
        overflow-y: auto !important;
    }

    body > aside {
        display: none !important;
    }

    body > main {
        display: block !important;
        width: 100%;
        height: auto !important;
        min-height: 100dvh;
        overflow: visible !important;
    }

    .pos-layout {
        display: block !important;
        width: 100%;
        min-width: 0;
        height: auto !important;
        min-height: 0;
        overflow: visible !important;
        padding-bottom: calc(9.75rem + env(safe-area-inset-bottom));
    }

    .pos-products {
        width: 100%;
        min-width: 0;
        height: auto !important;
        min-height: 0;
    }

    .pos-mobile-title {
        display: block !important;
        padding: 1rem 0.875rem 0.875rem;
        background: white;
        border-bottom: 1px solid #e2e8f0;
    }

    .pos-search-panel {
        margin: 0.625rem 0.75rem 0.5rem;
        padding: 0.75rem;
        gap: 0.625rem;
    }

    .pos-product-list {
        flex: none;
        overflow: visible;
        padding: 0 0.75rem 1rem;
    }

    .pos-product-list > div {
        gap: 0.625rem;
    }

    .pos-product-category {
        display: block;
        margin-bottom: 0.25rem;
        overflow: hidden;
        color: #64748b;
        font-size: 0.5625rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-overflow: ellipsis;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pos-product-add {
        display: flex !important;
        width: 2rem;
        height: 2rem;
        border-radius: 0.65rem;
    }

    .pos-mobile-cart-trigger.is-hidden {
        display: none !important;
    }

    .pos-cart-panel {
        display: none !important;
        position: fixed !important;
        z-index: 40 !important;
        inset: auto 0 calc(4.25rem + env(safe-area-inset-bottom)) !important;
        width: 100% !important;
        max-width: none !important;
        height: auto !important;
        max-height: 72dvh !important;
        margin: 0 !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 -12px 35px rgb(15 23 42 / 0.2) !important;
    }

    .pos-cart-panel.is-open {
        display: flex !important;
    }

    .pos-cart-panel > div:nth-child(2) {
        min-height: 4rem;
    }

    .pos-mobile-cart-trigger {
        display: flex !important;
        position: fixed;
        z-index: 40;
        right: 0.75rem;
        bottom: calc(4.25rem + env(safe-area-inset-bottom));
        left: 0.75rem;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        min-height: 3.5rem;
        padding: 0.5rem 0.625rem;
        border: 1px solid #1e293b;
        border-radius: 1rem;
        background: #0f172a;
        color: white;
        text-align: left;
        box-shadow: 0 8px 20px rgb(15 23 42 / 0.24);
    }

    .pos-mobile-cart-trigger .pos-mobile-cart-icon {
        display: flex;
        width: 2.5rem;
        height: 2.5rem;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 0.75rem;
        background: #2563eb;
    }

    .pos-mobile-cart-trigger .pos-mobile-cart-summary {
        display: flex;
        min-width: 0;
        flex: 1;
        flex-direction: column;
        gap: 0.1rem;
    }

    .pos-mobile-cart-trigger .pos-mobile-cart-action {
        flex: 0 0 auto;
        padding: 0.6rem 0.85rem;
        border-radius: 0.7rem;
        background: #2563eb;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .pos-mobile-cart-backdrop {
        position: fixed;
        z-index: 30;
        inset: 0;
        background: rgb(15 23 42 / 0.5);
    }

    #receiptModal > div {
        width: 100% !important;
        max-width: 24rem !important;
        max-height: 92dvh !important;
    }

    #receiptArea {
        min-width: 0;
    }
}

@media screen and (min-width: 768px) {
    .pos-product-category {
        display: none;
    }
}

@media screen and (min-width: 768px) and (max-width: 1199px) {
    body.cashier-tablet-layout > main {
        overflow: hidden;
    }

    body.cashier-tablet-layout .pos-layout {
        height: auto;
        min-height: 0;
        flex: 1;
    }

    body.cashier-tablet-layout .pos-product-list > div {
        grid-template-columns: repeat(auto-fill, minmax(12rem, 1fr));
        gap: 0.75rem;
    }

    body.cashier-tablet-layout .pos-cart-panel {
        width: 30%;
        min-width: 16rem;
        max-width: 22rem;
        margin-right: 1rem;
        border-radius: 1.25rem;
    }
}

/* Sembunyikan scrollbar tapi tetap bisa scroll */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent; 
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1; 
    border-radius: 10px;
}
.custom-scrollbar:hover::-webkit-scrollbar-thumb {
    background: #94a3b8; 
}

/* Print Styles */
@media print {
    @page {
        size: 80mm 200mm;
        margin: 0;
    }

    body * {
        visibility: hidden !important;
    }

    html, body {
        display: block !important;
        width: 80mm !important;
        height: auto !important;
        min-height: 0 !important;
        overflow: visible !important;
        position: static !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    main {
        width: 80mm !important;
        height: auto !important;
        min-height: 0 !important;
        overflow: visible !important;
    }

    #receiptModal {
        display: block !important;
        position: static !important;
        width: auto !important;
        height: auto !important;
        overflow: visible !important;
        padding: 0 !important;
        background: transparent !important;
        backdrop-filter: none !important;
        transform: none !important;
        visibility: visible !important;
    }

    #receiptModal > div {
        display: block !important;
        width: auto !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        position: static !important;
        transform: none !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    #receiptModal > div > :not(#receiptArea) {
        display: none !important;
    }

    #receiptArea, #receiptArea * {
        visibility: visible !important;
    }

    #receiptArea {
        display: block !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 80mm !important;
        box-sizing: border-box !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        margin: 0 !important;
        padding: 4mm !important;
        background: white !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
}
</style>

<script>
    function posApp() {
        return {
            produks: @json($produks),
            kategoris: @json($kategoris->map(fn ($kategori) => ['id' => $kategori->id, 'nama' => $kategori->nama])->values()),
            search: '',
            productCodeInput: '',
            productCodeMessage: '',
            productCodeMessageType: '',
            kategoriFilter: 0,
            cart: [],
            
            showPaymentModal: false,
            showRemovalPinModal: false,
            removalPin: '',
            removalPinError: '',
            removalPinLoading: false,
            pendingCartAction: null,
            showMobileCart: false,
            metode: 'cash',
            
            // State Diskon
            diskonTipe: 'persen', // 'persen' atau 'nominal'
            diskonPersen: '',
            diskonNominal: '',

            bayar: '',
            
            // State untuk Struk Modal Berhasil
            showSuccessModal: false,
            trxId: '',
            trxDate: '',
            completedCart: [],
            completedSubtotal: 0,
            completedDiskon: 0,
            completedTotal: 0,
            completedKasir: '',
            completedMetode: '',
            completedBayar: 0,
            completedKembalian: 0,
            
            get filteredProduks() {
                return this.produks.filter(p => {
                    const matchSearch = p.nama.toLowerCase().includes(this.search.toLowerCase()) || p.kode.toLowerCase().includes(this.search.toLowerCase());
                    const matchKat = this.kategoriFilter === 0 || p.kategori_id === this.kategoriFilter;
                    return matchSearch && matchKat;
                });
            },
            
            get cartItemCount() {
                return this.cart.reduce((sum, item) => sum + item.qty, 0);
            },
            
            getCartQty(id) {
                const item = this.cart.find(i => i.id === id);
                return item ? item.qty : 0;
            },

            kategoriNama(id) {
                return this.kategoris.find(kategori => kategori.id === id)?.nama || 'Produk';
            },

            get subtotal() {
                return this.cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            },

            // Kalkulasi Diskon Otomatis
            get nilaiDiskon() {
                if (this.diskonTipe === 'persen') {
                    let p = parseFloat(this.diskonPersen) || 0;
                    if (p > 100) p = 100;
                    if (p < 0) p = 0;
                    return (this.subtotal * p) / 100;
                } else {
                    let n = parseInt(this.diskonNominal) || 0;
                    return n > this.subtotal ? this.subtotal : n;
                }
            },

            get totalAkhir() {
                let final = this.subtotal - this.nilaiDiskon;
                return final < 0 ? 0 : Math.round(final);
            },

            // Dynamic Preset Cash Amounts
            get suggestedAmounts() {
                const total = this.totalAkhir;
                if (total === 0) return [0, 50000, 100000, 150000];
                
                let amounts = [total]; // Uang pas selalu ada
                
                // Pembulatan ke 50.000 atau 100.000 terdekat ke atas
                let next50k = Math.ceil(total / 50000) * 50000;
                if (next50k > total && !amounts.includes(next50k)) amounts.push(next50k);
                
                let next100k = Math.ceil(total / 100000) * 100000;
                if (next100k > total && !amounts.includes(next100k)) amounts.push(next100k);
                
                // Jika masih kurang dari 4 opsi, tambahkan pecahan ribuan/puluhan ribu
                let next10k = Math.ceil(total / 10000) * 10000;
                if (next10k > total && !amounts.includes(next10k)) amounts.push(next10k);
                
                let next20k = Math.ceil(total / 20000) * 20000;
                if (next20k > total && !amounts.includes(next20k)) amounts.push(next20k);
                
                return amounts.sort((a,b) => a - b).slice(0, 4); // Maksimal 4 tombol
            },

            get kembalian() {
                let b = this.bayar ? parseInt(this.bayar) : 0;
                return b - this.totalAkhir;
            },

            get isReadyToPay() {
                if (this.metode === 'cash') {
                    return this.bayar && this.kembalian >= 0;
                }
                return true;
            },
            
            addToCart(produk) {
                const item = this.cart.find(i => i.id === produk.id);
                if (item) {
                    if (item.qty < produk.stok) item.qty++;
                } else {
                    if (produk.stok > 0) {
                        this.cart.push({ ...produk, qty: 1 });
                    } else {
                        alert('Stok produk habis!');
                    }
                }
            },

            addProductByCode() {
                const code = this.productCodeInput.trim().toLocaleLowerCase();
                if (!code) {
                    this.productCodeMessage = 'Masukkan kode produk terlebih dahulu.';
                    this.productCodeMessageType = 'error';
                    return;
                }

                const produk = this.produks.find(item => item.kode.trim().toLocaleLowerCase() === code);
                if (!produk) {
                    this.productCodeMessage = 'Kode produk tidak ditemukan atau stok habis.';
                    this.productCodeMessageType = 'error';
                    return;
                }

                const item = this.cart.find(cartItem => cartItem.id === produk.id);
                if (item && item.qty >= produk.stok) {
                    this.productCodeMessage = `Stok ${produk.nama} sudah maksimal (${produk.stok}).`;
                    this.productCodeMessageType = 'error';
                    return;
                }

                this.addToCart(produk);
                this.productCodeInput = '';
                this.productCodeMessage = `${produk.nama} ditambahkan ke keranjang.`;
                this.productCodeMessageType = 'success';
            },
            
            updateQty(id, change) {
                const item = this.cart.find(i => i.id === id);
                if (!item) return;

                if (change < 0) {
                    this.requestCartRemoval({ type: 'decrease', id });
                    return;
                }

                const newQty = item.qty + change;
                if (newQty <= item.stok) {
                    item.qty = newQty;
                }
            },

            requestCartRemoval(action) {
                this.pendingCartAction = action;
                this.removalPin = '';
                this.removalPinError = '';
                this.showRemovalPinModal = true;
                setTimeout(() => document.getElementById('cartRemovalPin')?.focus(), 50);
            },

            closeRemovalPinModal() {
                if (this.removalPinLoading) return;

                this.showRemovalPinModal = false;
                this.pendingCartAction = null;
                this.removalPin = '';
                this.removalPinError = '';
            },

            async confirmCartRemoval() {
                if (this.removalPinLoading || !this.pendingCartAction) return;

                this.removalPinLoading = true;
                this.removalPinError = '';

                try {
                    const response = await fetch("{{ route('pos.verify-removal-pin') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ pin: this.removalPin }),
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        this.removalPinError = data.message || 'PIN tidak dapat diverifikasi.';
                        return;
                    }

                    if (this.pendingCartAction.type === 'clear') {
                        this.cart = [];
                    } else if (this.pendingCartAction.type === 'decrease') {
                        const item = this.cart.find(i => i.id === this.pendingCartAction.id);
                        if (item) {
                            if (item.qty <= 1) {
                                this.cart = this.cart.filter(i => i.id !== item.id);
                            } else {
                                item.qty--;
                            }
                        }
                    }

                    this.showRemovalPinModal = false;
                    this.pendingCartAction = null;
                    this.removalPin = '';
                } catch {
                    this.removalPinError = 'Gagal memverifikasi PIN. Periksa koneksi lalu coba lagi.';
                } finally {
                    this.removalPinLoading = false;
                }
            },
            
            formatRp(angka) {
                if (!angka && angka !== 0) return 'Rp0';
                return 'Rp' + new Intl.NumberFormat('id-ID').format(angka).replace(/,/g, '.');
            },
            
            formatInput(angka) {
                if (!angka && angka !== 0) return '';
                return new Intl.NumberFormat('id-ID').format(angka).replace(/,/g, '.');
            },
            
            parseInput(teks) {
                if (teks === null || teks === undefined) return '';
                let val = teks.toString().replace(/\D/g, '');
                return val ? parseInt(val, 10) : '';
            },
            
            openPaymentModal() {
                this.showMobileCart = false;
                this.showPaymentModal = true;
                this.metode = 'cash';
                this.diskonTipe = 'persen';
                this.diskonPersen = '';
                this.diskonNominal = '';
                this.updateBayarDefault();
                setTimeout(() => lucide.createIcons(), 50);
            },
            
            closePaymentModal() {
                this.showPaymentModal = false;
            },

            setDiskonPersen(val) {
                this.diskonTipe = 'persen';
                this.diskonPersen = val;
                this.updateBayarDefault();
            },

            updateBayarDefault() {
                if (this.metode === 'cash') {
                    this.bayar = this.totalAkhir; // Set bayar pas secara otomatis
                } else {
                    this.bayar = this.totalAkhir;
                }
            },

            init() {
                this.$watch('totalAkhir', (val) => {
                    if (this.metode !== 'cash') {
                        this.bayar = val;
                    }
                });
            },
            
            async processPayment() {
                if (!this.isReadyToPay) return;
                
                try {
                    const res = await fetch("{{ route('pos.checkout') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            subtotal: this.subtotal,
                            diskon: this.nilaiDiskon,
                            total: this.totalAkhir,
                            metode: this.metode,
                            bayar: this.metode === 'cash' ? this.bayar : this.totalAkhir,
                            items: this.cart
                        })
                    });
                    const data = await res.json();
                    if (data.success) {
                        // Persiapkan data struk
                        this.trxId = data.transaksi_id;
                        this.completedKasir = data.kasir;
                        this.completedKembalian = Number(data.kembalian);
                        let d = new Date();
                        this.trxDate = `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()} ${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`;
                        
                        this.completedCart = [...this.cart];
                        this.completedSubtotal = this.subtotal;
                        this.completedDiskon = this.nilaiDiskon;
                        this.completedTotal = this.totalAkhir;
                        this.completedMetode = this.metode;
                        this.completedBayar = this.metode === 'cash' ? this.bayar : this.totalAkhir;
                        
                        // Tutup modal bayar, tampilkan sukses
                        this.showPaymentModal = false;
                        this.showSuccessModal = true;
                        
                        // Icon init inside new modal
                        setTimeout(() => lucide.createIcons(), 50);
                    }
                } catch (e) {
                    alert('Terjadi kesalahan koneksi.');
                }
            },

            resetPOS() {
                this.cart = [];
                this.showMobileCart = false;
                this.showSuccessModal = false;
                location.reload(); // Reload to refresh stock
            },

            printReceipt() {
                window.print();
            }
        }
    }
</script>
@endsection
