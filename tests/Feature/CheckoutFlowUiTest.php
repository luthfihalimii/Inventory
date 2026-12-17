<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\InventoryUnit;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutFlowUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_stepper_and_sidebar_menus_render_correctly_for_user(): void
    {
        $user = $this->createUserWithRole('USER');
        $category = ItemCategory::create(['nama' => 'Kamera', 'status_aktif' => true]);
        $item = InventoryItem::create([
            'kode_item' => 'ENT-CAM-001',
            'nama' => 'Canon EOS',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ]);

        // Langkah 1: Catalog index & detail menampilkan stepper langkah 1 & floating cart kosong tanpa badge.
        $indexResponse = $this->actingAs($user)->get(route('inventory-items.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('aria-label="Tahapan peminjaman"', false);
        $indexResponse->assertSee('Catalog');
        $indexResponse->assertSee('data-catalog-visible="true"', false);
        $indexResponse->assertDontSee('Pengaturan Akun');
        $indexResponse->assertDontSee('SOP Peminjaman');
        $indexResponse->assertDontSee('Notifikasi & pengumuman');
        $indexResponse->assertDontSee('Keranjang Peminjaman');

        $showResponse = $this->actingAs($user)->get(route('inventory-items.show', $item));
        $showResponse->assertOk();
        $showResponse->assertSee('aria-label="Tahapan peminjaman"', false);

        // Langkah 2: Keranjang.
        $cartResponse = $this->actingAs($user)->get(route('loan-cart.index'));
        $cartResponse->assertOk();
        $cartResponse->assertSee('Cek Barang');

        // Langkah 3: Konfirmasi Checkout.
        $createResponse = $this->actingAs($user)
            ->withSession([
                'loan_cart' => [$item->id => 1],
                'loan_sop_acceptance' => ['version' => 'TEST', 'accepted_at' => now()->toIso8601String()],
            ])
            ->get(route('loan-requests.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('Konfirmasi Checkout');
    }

    public function test_admin_and_super_admin_do_not_see_checkout_stepper_or_removed_menus(): void
    {
        $admin = $this->createUserWithRole('ADMIN');
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');

        $adminResponse = $this->actingAs($admin)->get(route('inventory-items.index'));
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('aria-label="Tahapan peminjaman"', false);
        $adminResponse->assertDontSee('Pengaturan Akun');
        $adminResponse->assertDontSee('SOP Peminjaman');
        $adminResponse->assertSee('Notifikasi & pengumuman', false);
        $adminResponse->assertSee('Laporan');

        $superResponse = $this->actingAs($superAdmin)->get(route('dashboard'));
        $superResponse->assertOk();
        $superResponse->assertDontSee('Pengaturan Akun');
        $superResponse->assertDontSee('SOP Peminjaman');
        $superResponse->assertSee('Notifikasi & pengumuman', false);
        $superResponse->assertSee('Pengajuan Peminjaman');
        $superResponse->assertSee('Pengembalian');
        $superResponse->assertSee('Pelaporan Masalah');
    }

    public function test_catalog_cards_render_stock_pills_category_icons_and_no_active_badge(): void
    {
        $user = $this->createUserWithRole('USER');
        $cameraCategory = ItemCategory::create(['nama' => 'Kamera', 'status_aktif' => true]);
        $otherCategory = ItemCategory::create(['nama' => 'Lainnya', 'status_aktif' => true]);

        $twoUnitsItem = InventoryItem::create([
            'kode_item' => 'ENT-CAM-001',
            'nama' => 'Kamera Dua Unit',
            'kategori_id' => $cameraCategory->id,
            'status' => 'ACTIVE',
        ]);
        InventoryUnit::create([
            'inventory_item_id' => $twoUnitsItem->id,
            'kode_unit' => 'ENT-UNIT-0001-001',
            'kondisi' => 'GOOD',
            'status' => 'AVAILABLE',
        ]);
        InventoryUnit::create([
            'inventory_item_id' => $twoUnitsItem->id,
            'kode_unit' => 'ENT-UNIT-0001-002',
            'kondisi' => 'GOOD',
            'status' => 'AVAILABLE',
        ]);

        $oneUnitItem = InventoryItem::create([
            'kode_item' => 'ENT-OTR-001',
            'nama' => 'Barang Sisa Satu',
            'kategori_id' => $otherCategory->id,
            'status' => 'ACTIVE',
        ]);
        InventoryUnit::create([
            'inventory_item_id' => $oneUnitItem->id,
            'kode_unit' => 'ENT-UNIT-0002-001',
            'kondisi' => 'GOOD',
            'status' => 'AVAILABLE',
        ]);

        InventoryItem::create([
            'kode_item' => 'ENT-OTR-002',
            'nama' => 'Barang Habis',
            'kategori_id' => $otherCategory->id,
            'status' => 'ACTIVE',
        ]);

        $response = $this->actingAs($user)->get(route('inventory-items.index'));
        $response->assertOk();
        $response->assertSee('2 tersedia');
        $response->assertSee('Sisa 1');
        $response->assertSee('Habis');
        $response->assertSee('fa-camera', false);
        $response->assertSee('fa-box-open', false);
        $response->assertDontSee('Foto belum tersedia');
        $response->assertDontSee('<span class="status status-success">Aktif</span>', false);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['nama' => $roleName]);
        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        return $user;
    }
}
