<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CartRemovalPinTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_configure_a_cart_removal_pin_without_overwriting_it_when_left_blank(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
        ]));

        $this->put(route('setting.update'), $this->settingData([
            'cart_removal_pin' => '0042',
        ]))->assertRedirect(route('setting'));

        $pinHash = Setting::value('cart_removal_pin_hash');
        $this->assertNotSame('0042', $pinHash);
        $this->assertTrue(Hash::check('0042', $pinHash));

        $this->put(route('setting.update'), $this->settingData())
            ->assertRedirect(route('setting'));

        $this->assertSame($pinHash, Setting::value('cart_removal_pin_hash'));
    }

    public function test_cashier_can_verify_the_configured_pin_but_a_wrong_pin_is_rejected(): void
    {
        Setting::first()->update([
            'cart_removal_pin_hash' => Hash::make('0042'),
        ]);
        $this->actingAs(User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]));

        $this->postJson(route('pos.verify-removal-pin'), ['pin' => '1234'])
            ->assertUnprocessable()
            ->assertJson(['message' => 'PIN tidak sesuai.']);

        $this->postJson(route('pos.verify-removal-pin'), ['pin' => '0042'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_repeated_wrong_pin_attempts_are_rate_limited(): void
    {
        Setting::first()->update([
            'cart_removal_pin_hash' => Hash::make('0042'),
        ]);
        $this->actingAs(User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('pos.verify-removal-pin'), ['pin' => '1234'])
                ->assertUnprocessable();
        }

        $this->postJson(route('pos.verify-removal-pin'), ['pin' => '0042'])
            ->assertStatus(429);
    }

    public function test_cart_removal_is_rejected_until_an_admin_configures_a_pin(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]));

        $this->postJson(route('pos.verify-removal-pin'), ['pin' => '1234'])
            ->assertStatus(409)
            ->assertJson(['message' => 'PIN penghapusan belum diatur oleh admin.']);
    }

    public function test_pos_page_gates_cart_reduction_and_emptying_with_pin_confirmation(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'kasir',
            'status' => 'aktif',
        ]));

        $this->get(route('pos'))
            ->assertOk()
            ->assertSee("requestCartRemoval({ type: 'clear' })", false)
            ->assertSee("requestCartRemoval({ type: 'decrease', id: item.id })", false)
            ->assertSee('confirmCartRemoval()', false);
    }

    /**
     * @return array<string, string>
     */
    private function settingData(array $overrides = []): array
    {
        return array_merge([
            'nama_toko' => 'Toko Tes',
            'alamat_toko' => 'Jl. Tes No. 1',
            'no_telp' => '081234567890',
            'footer_struk' => 'Terima kasih',
            'bank_nama' => 'BCA',
            'bank_rekening' => '1234567890',
            'bank_atas_nama' => 'Toko Tes',
        ], $overrides);
    }
}
