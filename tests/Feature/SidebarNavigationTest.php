<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sidebar_uses_requested_order_and_hides_point_of_sale(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Dashboard',
                'Manajemen Produk',
                'Laporan Penjualan',
                'Manajemen Akun',
                'Pengaturan',
            ])
            ->assertDontSee('title="Kategori"', false)
            ->assertDontSee('title="Point of Sale"', false)
            ->assertSee('text-slate-800 admin-responsive-layout" x-data=', false)
            ->assertSee('mobile-admin-header', false)
            ->assertSee('mobile-admin-nav', false)
            ->assertSee('grid-template-columns: repeat(5, minmax(0, 1fr))', false)
            ->assertDontSee('text-slate-800 cashier-tablet-layout" x-data=', false);
    }

    public function test_category_page_redirects_to_product_management(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]));

        $this->get(route('kategori'))
            ->assertRedirect(route('produk'));
    }

    public function test_cashier_sidebar_keeps_point_of_sale_and_transaction_history(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]));

        $this->get(route('pos'))
            ->assertOk()
            ->assertSee('text-slate-800 cashier-tablet-layout" x-data=', false)
            ->assertSee('mobile-cashier-header', false)
            ->assertSee('mobile-cashier-nav', false)
            ->assertDontSee('<nav class="mobile-admin-nav" aria-label="Navigasi admin">', false)
            ->assertSee('Pilih produk')
            ->assertSee('Total pesanan')
            ->assertSee('Lihat')
            ->assertSee('Ketik / scan kode produk')
            ->assertSee('addProductByCode()', false)
            ->assertSee('Kode produk tidak ditemukan atau stok habis.')
            ->assertSee('tabletNavOpen = !tabletNavOpen', false)
            ->assertSee('grid-template-columns: repeat(3, minmax(0, 1fr))', false)
            ->assertSee('rounded-full', false)
            ->assertSee('title="Point of Sale"', false)
            ->assertSee('title="Riwayat Transaksi"', false);

        $this->get(route('produk'))
            ->assertOk()
            ->assertSee('text-slate-800 cashier-tablet-layout" x-data=', false);

        $this->get(route('riwayat'))
            ->assertOk()
            ->assertSee('text-slate-800 cashier-tablet-layout" x-data=', false);
    }
}
