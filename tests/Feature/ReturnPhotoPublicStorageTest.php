<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\InventoryUnit;
use App\Models\ItemCategory;
use App\Models\LoanDetail;
use App\Models\LoanDetailUnit;
use App\Models\LoanRequest;
use App\Models\ReturnPhoto;
use App\Models\ReturnRecord;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReturnPhotoPublicStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_return_submission_stores_photos_on_public_disk_and_renders_storage_urls(): void
    {
        Storage::fake('public');

        [$user, $loanRequest] = $this->createBorrowedLoan();
        $photoFile = UploadedFile::fake()->image('condition.jpg', 640, 480);
        $plannedReturn = $loanRequest->waktu_selesai->format('Y-m-d\TH:i');

        $response = $this->actingAs($user)->post(route('return-records.store', $loanRequest), [
            'waktu_pengembalian_diminta' => $plannedReturn,
            'catatan_pengguna' => 'Barang lengkap dan bersih.',
            'photos' => [$photoFile],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $returnRecord = ReturnRecord::where('loan_request_id', $loanRequest->id)->firstOrFail();
        $photo = ReturnPhoto::where('return_record_id', $returnRecord->id)->firstOrFail();

        $this->assertStringStartsWith('return-photos/', $photo->file_path);
        Storage::disk('public')->assertExists($photo->file_path);

        $expectedUrl = asset('storage/'.$photo->file_path);

        $showResponse = $this->actingAs($user)->get(route('return-records.show', $returnRecord));
        $showResponse->assertOk();
        $showResponse->assertSee('href="'.$expectedUrl.'"', false);
        $showResponse->assertSee('src="'.$expectedUrl.'"', false);
    }

    public function test_return_submission_requires_at_least_one_photo(): void
    {
        Storage::fake('public');

        [$user, $loanRequest] = $this->createBorrowedLoan();

        $response = $this->actingAs($user)->post(route('return-records.store', $loanRequest), [
            'waktu_pengembalian_diminta' => $loanRequest->waktu_selesai->format('Y-m-d\TH:i'),
        ]);

        $response->assertSessionHasErrors('photos');
        $this->assertDatabaseCount('return_records', 0);
    }

    public function test_private_disk_and_controller_photo_route_are_removed(): void
    {
        [$user] = $this->createBorrowedLoan();

        $this->assertNull(config('filesystems.disks.private'));
        $this->assertFalse(Route::has('return-photos.show'));

        $this->actingAs($user)->get('/return-photos/1')->assertNotFound();
    }

    /**
     * @return array{0: User, 1: LoanRequest}
     */
    private function createBorrowedLoan(): array
    {
        $role = Role::firstOrCreate(['nama' => 'USER']);
        $user = User::factory()->create();
        $user->roles()->attach($role->id);

        $category = ItemCategory::create([
            'nama' => 'Kamera',
            'status_aktif' => true,
        ]);

        $item = InventoryItem::create([
            'kode_item' => 'INV-CAM-001',
            'nama' => 'Kamera Mirrorless',
            'kategori_id' => $category->id,
            'status' => 'ACTIVE',
        ]);

        $unit = InventoryUnit::create([
            'inventory_item_id' => $item->id,
            'kode_unit' => 'ENT-UNIT-0001-001',
            'kondisi' => 'GOOD',
            'status' => 'BORROWED',
        ]);

        $loanRequest = LoanRequest::create([
            'kode_pengajuan' => 'LOAN-TEST-001',
            'user_id' => $user->id,
            'kategori' => 'SCHEDULED',
            'waktu_mulai' => now()->subHour()->startOfMinute(),
            'waktu_selesai' => now()->addHours(2)->startOfMinute(),
            'status' => 'BORROWED',
        ]);

        $detail = LoanDetail::create([
            'loan_request_id' => $loanRequest->id,
            'inventory_item_id' => $item->id,
            'jumlah' => 1,
        ]);

        LoanDetailUnit::create([
            'loan_detail_id' => $detail->id,
            'inventory_unit_id' => $unit->id,
            'status' => 'ACTIVE',
        ]);

        return [$user, $loanRequest];
    }
}
