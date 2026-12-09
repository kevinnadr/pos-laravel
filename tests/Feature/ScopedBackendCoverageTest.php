<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ScopedBackendCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_login_and_logout(): void
    {
        $cashier = User::factory()->create([
            'username' => 'kasiraktif',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->post(route('login.post'), [
            'username' => $cashier->username,
            'password' => 'password123',
        ])->assertRedirect(route('pos'));

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_and_failed_login_does_not_authenticate(): void
    {
        $inactive = User::factory()->create([
            'username' => 'kasirinaktif',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'status' => 'nonaktif',
        ]);

        $this->post(route('login.post'), [
            'username' => $inactive->username,
            'password' => 'password123',
        ])->assertRedirect()
            ->assertSessionHas('error', 'Akun Anda nonaktif.');

        $this->assertGuest();

        $this->post(route('login.post'), [
            'username' => $inactive->username,
            'password' => 'wrong-password',
        ])->assertRedirect()
            ->assertSessionHas('error', 'Username atau password salah.');

        $this->assertGuest();
    }

    public function test_admin_can_access_reports_but_cashier_cannot(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('laporan'))
            ->assertOk();

        $this->actingAs($cashier)
            ->get(route('laporan'))
            ->assertForbidden();
    }

    public function test_discounted_checkout_persists_items_and_decrements_stock(): void
    {
        $cashier = User::factory()->create([
            'name' => 'Kasir Transaksi',
            'role' => 'kasir',
            'status' => 'aktif',
        ]);
        $category = Kategori::create(['nama' => 'Raket']);
        $product = Produk::create([
            'kode' => 'RKT-SYNC',
            'nama' => 'Raket Sinkron',
            'kategori_id' => $category->id,
            'harga' => 10000,
            'harga_modal' => 7000,
            'stok' => 5,
            'min_stok' => 1,
        ]);

        $this->actingAs($cashier)
            ->postJson(route('pos.checkout'), [
                'subtotal' => 20000,
                'diskon' => 2000,
                'total' => 18000,
                'metode' => 'cash',
                'bayar' => 20000,
                'items' => [
                    ['id' => $product->id, 'qty' => 2],
                ],
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'kasir' => 'Kasir Transaksi',
                'kembalian' => 2000,
            ]);

        $transaction = Transaksi::where('kasir', 'Kasir Transaksi')->firstOrFail();

        $this->assertDatabaseHas('transaksis', [
            'id' => $transaction->id,
            'subtotal' => 20000,
            'diskon' => 2000,
            'total' => 18000,
            'bayar' => 20000,
        ]);
        $this->assertDatabaseHas('transaksi_items', [
            'transaksi_id' => $transaction->id,
            'produk_id' => $product->id,
            'nama_produk' => 'Raket Sinkron',
            'harga' => 10000,
            'harga_modal' => 7000,
            'qty' => 2,
        ]);
        $this->assertSame(3, (int) $product->fresh()->stok);
    }

    public function test_checkout_rejects_quantity_above_available_stock(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProduct(3);

        $this->actingAs($cashier)
            ->postJson(route('pos.checkout'), [
                'subtotal' => 40000,
                'diskon' => 0,
                'total' => 40000,
                'metode' => 'cash',
                'bayar' => 40000,
                'items' => [
                    ['id' => $product->id, 'qty' => 4],
                ],
            ])
            ->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('transaksis', 0);
        $this->assertSame(3, (int) $product->fresh()->stok);
    }

    public function test_checkout_rejects_payment_below_total_and_non_positive_quantity(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProduct(5);

        $this->actingAs($cashier)
            ->postJson(route('pos.checkout'), [
                'subtotal' => 10000,
                'diskon' => 0,
                'total' => 10000,
                'metode' => 'cash',
                'bayar' => 9000,
                'items' => [
                    ['id' => $product->id, 'qty' => 1],
                ],
            ])
            ->assertJsonValidationErrors('bayar');

        $this->actingAs($cashier)
            ->postJson(route('pos.checkout'), [
                'subtotal' => 10000,
                'diskon' => 0,
                'total' => 10000,
                'metode' => 'cash',
                'bayar' => 10000,
                'items' => [
                    ['id' => $product->id, 'qty' => 0],
                ],
            ])
            ->assertJsonValidationErrors('items.0.qty');

        $this->actingAs($cashier)
            ->postJson(route('pos.checkout'), [
                'subtotal' => 10000,
                'diskon' => 0,
                'total' => 10000,
                'metode' => 'cash',
                'bayar' => 10000,
                'items' => [
                    ['id' => $product->id, 'qty' => 'invalid'],
                ],
            ])
            ->assertJsonValidationErrors('items.0.qty');

        $this->assertDatabaseCount('transaksis', 0);
        $this->assertSame(5, (int) $product->fresh()->stok);
    }

    public function test_report_totals_and_sales_csv_export_include_grand_total(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $transaction = $this->createReportTransaction('TRX-CSV-1', 18000, 20000);
        $this->createReportItem($transaction, 'Raket CSV', 10000, 7000, 2);

        $this->actingAs($admin)
            ->get(route('laporan', ['filter' => 'semua']))
            ->assertOk()
            ->assertViewHas('jumlahTransaksi', 1)
            ->assertViewHas('totalPenjualan', 18000)
            ->assertViewHas('totalModal', 14000)
            ->assertViewHas('labaKotor', 4000);

        $response = $this->actingAs($admin)
            ->get(route('laporan.export.penjualan', ['filter' => 'semua']));

        $response->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringContainsString('TRX-CSV-1', $csv);
        $this->assertStringContainsString('TOTAL KESELURUHAN', $csv);
        $this->assertStringContainsString('18000', $csv);
    }

    public function test_financial_csv_export_calculates_item_sales_cost_and_profit_totals(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $transaction = $this->createReportTransaction('TRX-FINANCE-1', 18000, 20000);
        $this->createReportItem($transaction, 'Raket Keuangan', 10000, 7000, 2);

        $response = $this->actingAs($admin)
            ->get(route('laporan.export.keuangan', ['filter' => 'semua']));

        $response->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Raket Keuangan', $csv);
        $this->assertStringContainsString('20000', $csv);
        $this->assertStringContainsString('14000', $csv);
        $this->assertStringContainsString('6000', $csv);
        $this->assertStringContainsString('TOTAL KESELURUHAN', $csv);
    }

    private function createCashier(): User
    {
        return User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]);
    }

    private function createProduct(int $stock): Produk
    {
        $category = Kategori::create(['nama' => 'Kategori Tes']);

        return Produk::create([
            'kode' => 'PRD-' . uniqid(),
            'nama' => 'Produk Tes',
            'kategori_id' => $category->id,
            'harga' => 10000,
            'harga_modal' => 7000,
            'stok' => $stock,
            'min_stok' => 1,
        ]);
    }

    private function createReportTransaction(string $id, int $total, int $paid): Transaksi
    {
        return Transaksi::create([
            'id' => $id,
            'kasir' => 'Kasir Laporan',
            'subtotal' => $paid,
            'diskon' => $paid - $total,
            'total' => $total,
            'metode' => 'cash',
            'bayar' => $paid,
        ]);
    }

    private function createReportItem(
        Transaksi $transaction,
        string $name,
        int $price,
        int $cost,
        int $quantity
    ): TransaksiItem {
        return TransaksiItem::create([
            'transaksi_id' => $transaction->id,
            'nama_produk' => $name,
            'harga' => $price,
            'harga_modal' => $cost,
            'qty' => $quantity,
        ]);
    }
}
