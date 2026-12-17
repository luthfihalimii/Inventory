<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\InventoryUnit;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use App\Support\InventoryUnitCodeGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InventoryCodeGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_code_is_auto_generated_with_max_plus_one_and_locked_on_update(): void
    {
        $admin = $this->createUserWithRole('ADMIN');
        $category = ItemCategory::create(['nama' => 'Kamera', 'status_aktif' => true]);
        $item = InventoryItem::create([
            'kode_item' => 'ENT-CAM-001',
            'nama' => 'Sony A7 III',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ]);

        // Input kode_unit manual harus diabaikan.
        $this->actingAs($admin)->post(route('inventory-units.store'), [
            'inventory_item_id' => $item->id,
            'kode_unit' => 'MANUAL-999',
            'kondisi' => 'GOOD',
        ])->assertRedirect(route('inventory-units.index'));

        $this->actingAs($admin)->post(route('inventory-units.store'), [
            'inventory_item_id' => $item->id,
            'kondisi' => 'GOOD',
        ])->assertRedirect(route('inventory-units.index'));

        $prefix = InventoryUnitCodeGenerator::prefixForItem($item->id);
        $first = InventoryUnit::where('kode_unit', $prefix.'001')->firstOrFail();
        $second = InventoryUnit::where('kode_unit', $prefix.'002')->firstOrFail();

        // Hapus nomor pertama, lalu buat unit baru: nomor hilang tidak boleh dipakai ulang (harus max + 1 = 003).
        $first->delete();

        $this->actingAs($admin)->post(route('inventory-units.store'), [
            'inventory_item_id' => $item->id,
            'kondisi' => 'MINOR_DAMAGE',
        ])->assertRedirect(route('inventory-units.index'));

        $this->assertDatabaseHas('inventory_units', [
            'inventory_item_id' => $item->id,
            'kode_unit' => $prefix.'003',
        ]);

        // Update unit tidak boleh mengubah kode_unit.
        $this->actingAs($admin)->put(route('inventory-units.update', $second), [
            'inventory_item_id' => $item->id,
            'kode_unit' => 'DIUBAH-MANUAL',
            'kondisi' => 'GOOD',
            'catatan' => 'Terawat',
        ])->assertRedirect(route('inventory-units.index'));

        $this->assertSame($prefix.'002', $second->fresh()->kode_unit);
    }

    public function test_unit_import_uses_unified_max_plus_one_sequence_after_manual_units(): void
    {
        $admin = $this->createUserWithRole('ADMIN');
        $category = ItemCategory::create(['nama' => 'Audio', 'status_aktif' => true]);
        $item = InventoryItem::create([
            'kode_item' => 'ENT-AUD-001',
            'nama' => 'Zoom H6',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ]);

        $prefix = InventoryUnitCodeGenerator::prefixForItem($item->id);

        InventoryUnit::create([
            'inventory_item_id' => $item->id,
            'kode_unit' => $prefix.'002',
            'kondisi' => 'GOOD',
            'status' => 'AVAILABLE',
        ]);

        $csv = "kode_item,nama_item,jumlah,harga_pembelian,tanggal_pembelian,kondisi,catatan\n"
            ."ENT-AUD-001,Zoom H6,2,3500000,2026-01-10,GOOD,Batch impor\n";
        $file = UploadedFile::fake()->createWithContent('units.csv', $csv);

        $this->actingAs($admin)->post(route('inventory-units.import.store'), [
            'file' => $file,
        ])->assertRedirect(route('inventory-units.index'));

        $this->assertDatabaseHas('inventory_units', ['kode_unit' => $prefix.'003']);
        $this->assertDatabaseHas('inventory_units', ['kode_unit' => $prefix.'004']);
        $this->assertDatabaseMissing('inventory_units', ['kode_unit' => $prefix.'001']);
    }

    public function test_item_code_adds_ent_prefix_uppercases_and_validates_format_and_uniqueness(): void
    {
        $admin = $this->createUserWithRole('ADMIN');
        $category = ItemCategory::create(['nama' => 'Lensa', 'status_aktif' => true]);

        // Input huruf kecil + spasi di pinggir otomatis dinormalisasi ke ENT-LEN-01.
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'kode_item_suffix' => '  len-01  ',
            'nama' => 'Canon 50mm f/1.8',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ])->assertRedirect(route('inventory-items.index'));

        $created = InventoryItem::where('kode_item', 'ENT-LEN-01')->firstOrFail();

        // Duplikat kode hasil gabungan ditolak.
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'kode_item_suffix' => 'len-01',
            'nama' => 'Canon 50mm Duplikat',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ])->assertSessionHasErrors('kode_item_suffix');

        // Mengetik ENT- dua kali ditolak.
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'kode_item_suffix' => 'ent-len-02',
            'nama' => 'Canon 85mm',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ])->assertSessionHasErrors('kode_item_suffix');

        // Karakter di luar [A-Z0-9_-] ditolak.
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'kode_item_suffix' => 'LEN 02!',
            'nama' => 'Canon 35mm',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ])->assertSessionHasErrors('kode_item_suffix');

        // Edit menjaga kode_item tetap readonly (baik ENT- maupun data lama non-ENT-).
        $legacy = InventoryItem::create([
            'kode_item' => 'DEMO-CAMERA',
            'nama' => 'Kamera Lama',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($admin)->put(route('inventory-items.update', $legacy), [
            'kode_item' => 'ENT-DIUBAH',
            'kode_item_suffix' => 'DIUBAH',
            'nama' => 'Kamera Lama Diperbarui',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ])->assertRedirect(route('inventory-items.index'));

        $this->assertSame('DEMO-CAMERA', $legacy->fresh()->kode_item);
        $this->assertSame('ENT-LEN-01', $created->fresh()->kode_item);
    }

    public function test_item_import_requires_ent_prefix_and_rejects_double_ent_prefix(): void
    {
        $admin = $this->createUserWithRole('ADMIN');
        ItemCategory::create(['nama' => 'Lighting', 'status_aktif' => true]);

        $invalidCsv = "kode_barang,nama_barang,kategori,status,deskripsi\n"
            ."DEMO-LIGHT-01,Lampu Tanpa ENT,Lighting,ACTIVE,Catatan\n";
        $this->actingAs($admin)->post(route('inventory-items.import.store'), [
            'file' => UploadedFile::fake()->createWithContent('bad1.csv', $invalidCsv),
        ])->assertSessionHasErrors('file');

        $doublePrefixCsv = "kode_barang,nama_barang,kategori,status,deskripsi\n"
            ."ENT-ENT-LIGHT-01,Lampu Ganda,Lighting,ACTIVE,Catatan\n";
        $this->actingAs($admin)->post(route('inventory-items.import.store'), [
            'file' => UploadedFile::fake()->createWithContent('bad2.csv', $doublePrefixCsv),
        ])->assertSessionHasErrors('file');

        $validCsv = "kode_barang,nama_barang,kategori,status,deskripsi\n"
            ."ent-light-01,Lampu Studio LED,Lighting,ACTIVE,Lampu utama\n";
        $this->actingAs($admin)->post(route('inventory-items.import.store'), [
            'file' => UploadedFile::fake()->createWithContent('good.csv', $validCsv),
        ])->assertRedirect(route('inventory-items.index'));

        $this->assertDatabaseHas('inventory_items', [
            'kode_item' => 'ENT-LIGHT-01',
            'nama' => 'Lampu Studio LED',
        ]);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['nama' => $roleName]);
        $user = User::factory()->manager(strtolower($roleName).'-'.uniqid())->create();
        $user->roles()->attach($role->id);

        return $user;
    }
}
