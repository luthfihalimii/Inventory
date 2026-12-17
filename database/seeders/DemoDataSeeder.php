<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\Comment;
use App\Models\Division;
use App\Models\Generation;
use App\Models\InventoryItem;
use App\Models\InventoryUnit;
use App\Models\ItemCategory;
use App\Models\ItemIssueReport;
use App\Models\LoanCancellationRequest;
use App\Models\LoanRequest;
use App\Models\LoanStatusHistory;
use App\Models\ManagerTerm;
use App\Models\Member;
use App\Models\Position;
use App\Models\ReturnChecklistResult;
use App\Models\ReturnPhoto;
use App\Models\ReturnRecord;
use App\Models\ReturnUnitInspection;
use App\Models\Role;
use App\Models\User;
use App\Notifications\LoanRequestNotification;
use App\Support\AnnouncementHtmlSanitizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    private const DEMO_PASSWORD = 'admin1234';

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DemoDataSeeder hanya boleh dijalankan pada environment local atau testing.');
        }

        $this->call([
            RoleSeeder::class,
            DivisionSeeder::class,
            PositionSeeder::class,
            GenerationSeeder::class,
            ItemCategorySeeder::class,
        ]);

        $this->copyDemoImages();

        DB::transaction(function (): void {
            $this->seedDemoRecords();
        });
    }

    private function seedDemoRecords(): void
    {
        $roles = Role::query()
            ->whereIn('nama', ['USER', 'ADMIN', 'SUPER_ADMIN'])
            ->get()
            ->keyBy('nama');

        $division = Division::firstOrCreate(
            ['nama' => 'Data Uji'],
            ['status_aktif' => true],
        );
        $generation = Generation::firstOrCreate(['nama' => 'Data Uji']);
        $memberPosition = Position::firstOrCreate(['nama' => 'Anggota']);
        $adminPosition = Position::firstOrCreate(['nama' => 'Koordinator LAB']);
        $superAdminPosition = Position::firstOrCreate(['nama' => 'Ketua']);

        $users = [
            $this->createDemoAccount(
                null,
                'DEMO-INV-M-01',
                '3126600122',
                'Demo Anggota Inventory 01',
                $roles['USER'],
                $division,
                $memberPosition,
                $generation,
            ),
            $this->createDemoAccount(
                null,
                'DEMO-INV-M-02',
                '3399999002',
                'Demo Anggota Inventory 02',
                $roles['USER'],
                $division,
                $memberPosition,
                $generation,
            ),
        ];

        $admin = $this->managerAccount(
            $roles['ADMIN'],
            'admin@ent.com',
            'DEMO-INV-M-ADMIN',
            '3399999010',
            'Koordinator LAB ENT',
            $division,
            $adminPosition,
            $generation,
        );
        $superAdmin = $this->managerAccount(
            $roles['SUPER_ADMIN'],
            'superadmin@ent.com',
            'DEMO-INV-M-SUPER',
            '3399999020',
            'Webmaster ENT',
            $division,
            $superAdminPosition,
            $generation,
        );

        [$items, $units] = $this->seedInventory();
        $loans = $this->seedLoans($users, $admin, $items, $units);

        $this->seedReturns($loans, $admin, $units);
        $this->seedOperationalRecords($users, $admin, $units);
        $this->seedCancellations($loans, $users, $admin);
        $this->seedComments($loans, $users);
        $announcement = $this->seedAnnouncements($admin);
        $this->seedAuditLogs($admin, $superAdmin, $items, $loans, $announcement);
        $this->seedNotifications($users[0], $admin, $loans);
    }

    private function createDemoAccount(
        ?string $username,
        string $memberCode,
        string $nrp,
        string $name,
        Role $role,
        Division $division,
        Position $position,
        Generation $generation,
    ): User {
        $member = Member::updateOrCreate(
            ['kode' => $memberCode],
            [
                'nrp' => $nrp,
                'nama' => $name,
                'divisi_id' => $division->id,
                'jabatan_id' => $position->id,
                'generasi_id' => $generation->id,
                'status' => 'ACTIVE',
            ],
        );

        $attributes = $username !== null
            ? ['username' => $username]
            : ['member_id' => $member->id];

        $user = User::updateOrCreate(
            $attributes,
            [
                'member_id' => $member->id,
                'username' => $username,
                'password' => self::DEMO_PASSWORD,
                'status' => 'ACTIVE',
                'must_change_password' => false,
            ],
        );

        $user->roles()->sync([$role->id]);

        return $user;
    }

    private function managerAccount(
        Role $role,
        string $username,
        string $memberCode,
        string $nrp,
        string $name,
        Division $division,
        Position $position,
        Generation $generation,
    ): User {
        $activeTerm = ManagerTerm::query()
            ->with('account')
            ->where('role_id', $role->id)
            ->whereNull('ended_at')
            ->first();

        if ($activeTerm?->account !== null) {
            return $activeTerm->account;
        }

        $existingAccount = User::query()
            ->where('status', 'ACTIVE')
            ->whereHas('roles', fn ($query) => $query->where('roles.id', $role->id))
            ->first();

        $account = $existingAccount ?? $this->createDemoAccount(
            $username,
            $memberCode,
            $nrp,
            $name,
            $role,
            $division,
            $position,
            $generation,
        );

        ManagerTerm::firstOrCreate(
            [
                'user_id' => $account->id,
                'role_id' => $role->id,
                'ended_at' => null,
            ],
            [
                'member_id' => $account->member_id,
                'started_at' => now()->subMonths(3),
                'notes' => 'Masa jabatan untuk data uji lokal.',
                'created_by' => $account->id,
            ],
        );

        return $account;
    }

    /**
     * @return array{0: array<string, InventoryItem>, 1: array<string, array<string, InventoryUnit>>}
     */
    private function seedInventory(): array
    {
        $specifications = [
            'camera' => ['DEMO-ITEM-CAM', 'Kamera Mirrorless Demo', 'Kamera', 12500000],
            'lens' => ['DEMO-ITEM-LENS', 'Lensa Serbaguna Demo', 'Lensa', 6800000],
            'light' => ['DEMO-ITEM-LIGHT', 'Lampu LED Produksi Demo', 'Lighting & Aksesori', 1750000],
            'audio' => ['DEMO-ITEM-AUDIO', 'Perekam Audio Demo', 'Audio & Recorder', 3200000],
            'tripod' => ['DEMO-ITEM-TRIPOD', 'Tripod Produksi Demo', 'Tripod & Penyangga', 950000],
            'battery' => ['DEMO-ITEM-BATTERY', 'Paket Baterai Demo', 'Baterai & Charger', 650000],
            'media' => ['DEMO-ITEM-MEDIA', 'Kartu Memori Demo', 'Media & Penyimpanan', 480000],
            'gimbal' => ['DEMO-ITEM-GIMBAL', 'Stabilizer Kamera Demo', 'Rigging & Stabilizer', 4200000],
            'uniform' => ['DEMO-ITEM-UNIFORM', 'Rompi Kru Demo', 'Pakaian & Seragam', 225000],
        ];

        $categories = ItemCategory::query()->get()->keyBy('nama');
        $items = [];
        $units = [];
        $now = now();

        foreach ($specifications as $key => [$code, $name, $categoryName, $price]) {
            $category = $categories->get($categoryName);

            if ($category === null) {
                throw new RuntimeException("Kategori inventaris '{$categoryName}' tidak ditemukan.");
            }

            $items[$key] = InventoryItem::updateOrCreate(
                ['kode_item' => $code],
                [
                    'nama' => $name,
                    'deskripsi' => 'Data sementara untuk pengujian modul inventaris.',
                    'kategori_id' => $category->id,
                    'status' => 'ACTIVE',
                ],
            );

            for ($unitNumber = 1; $unitNumber <= 3; $unitNumber++) {
                $unitCode = 'DEMO-'.strtoupper($key).'-'.str_pad((string) $unitNumber, 2, '0', STR_PAD_LEFT);
                $condition = $this->initialUnitCondition($key, $unitNumber);
                $units[$key][(string) $unitNumber] = InventoryUnit::updateOrCreate(
                    ['kode_unit' => $unitCode],
                    [
                        'inventory_item_id' => $items[$key]->id,
                        'harga_pembelian' => $price,
                        'tanggal_pembelian' => $now->copy()->subMonths(8 + $unitNumber)->toDateString(),
                        'kondisi' => $condition,
                        'status' => $condition === 'DAMAGED' ? 'MAINTENANCE' : 'AVAILABLE',
                        'catatan' => $condition === 'DAMAGED' ? 'Unit demo menunggu pemeriksaan teknisi.' : null,
                    ],
                );
            }
        }

        $inactiveCategory = $categories->get('Kamera');

        if ($inactiveCategory === null) {
            throw new RuntimeException('Kategori inventaris Kamera tidak ditemukan.');
        }

        $items['inactive'] = InventoryItem::updateOrCreate(
            ['kode_item' => 'DEMO-ITEM-INACTIVE'],
            [
                'nama' => 'Kamera Cadangan Nonaktif Demo',
                'deskripsi' => 'Contoh barang nonaktif untuk menguji filter inventaris.',
                'kategori_id' => $inactiveCategory->id,
                'status' => 'INACTIVE',
            ],
        );

        return [$items, $units];
    }

    private function initialUnitCondition(string $itemKey, int $unitNumber): string
    {
        if ($itemKey === 'camera' && $unitNumber === 3) {
            return 'DAMAGED';
        }

        if (in_array($itemKey, ['lens', 'tripod', 'audio'], true) && $unitNumber === 3) {
            return 'MINOR_DAMAGE';
        }

        return 'GOOD';
    }

    /**
     * @param  array<int, User>  $users
     * @param  array<string, InventoryItem>  $items
     * @param  array<string, array<string, InventoryUnit>>  $units
     * @return array<string, LoanRequest>
     */
    private function seedLoans(array $users, User $admin, array $items, array $units): array
    {
        $now = now();
        $specifications = [
            'pending' => [
                'code' => 'DEMO-LOAN-PENDING',
                'user' => $users[0],
                'category' => 'SCHEDULED',
                'status' => 'PENDING',
                'start' => $now->copy()->addDays(3),
                'end' => $now->copy()->addDays(3)->addHours(6),
                'created' => $now->copy()->subHours(2),
                'decision' => null,
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'events' => [[null, 'PENDING', 'user', 'created']],
                'allocations' => [],
            ],
            'approved' => [
                'code' => 'DEMO-LOAN-APPROVED',
                'user' => $users[1],
                'category' => 'SCHEDULED',
                'status' => 'APPROVED',
                'start' => $now->copy()->addDays(4),
                'end' => $now->copy()->addDays(4)->addHours(5),
                'created' => $now->copy()->subDays(1),
                'decision' => $now->copy()->subHours(20),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'events' => [[null, 'PENDING', 'user', 'created'], ['PENDING', 'APPROVED', 'admin', 'decision']],
                'allocations' => [['camera', ['1'], 'ACTIVE']],
            ],
            'approved_cancel_rejected' => [
                'code' => 'DEMO-LOAN-APPROVED-2',
                'user' => $users[0],
                'category' => 'URGENT',
                'status' => 'APPROVED',
                'start' => $now->copy()->addDays(6),
                'end' => $now->copy()->addDays(6)->addHours(4),
                'created' => $now->copy()->subDays(2),
                'decision' => $now->copy()->subDays(2)->addHour(),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'events' => [[null, 'PENDING', 'user', 'created'], ['PENDING', 'APPROVED', 'admin', 'decision']],
                'allocations' => [['gimbal', ['1'], 'ACTIVE']],
            ],
            'needs_adjustment' => [
                'code' => 'DEMO-LOAN-ADJUSTMENT',
                'user' => $users[1],
                'category' => 'SCHEDULED',
                'status' => 'NEEDS_ADJUSTMENT',
                'start' => $now->copy()->addDays(8),
                'end' => $now->copy()->addDays(8)->addHours(4),
                'created' => $now->copy()->subHours(10),
                'decision' => $now->copy()->subHours(9),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'events' => [[null, 'PENDING', 'user', 'created'], ['PENDING', 'NEEDS_ADJUSTMENT', 'admin', 'decision']],
                'allocations' => [],
            ],
            'borrowed' => [
                'code' => 'DEMO-LOAN-BORROWED',
                'user' => $users[0],
                'category' => 'URGENT',
                'status' => 'BORROWED',
                'start' => $now->copy()->subHours(2),
                'end' => $now->copy()->addHours(8),
                'created' => $now->copy()->subDays(1),
                'decision' => $now->copy()->subHours(5),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'events' => [
                    [null, 'PENDING', 'user', 'created'],
                    ['PENDING', 'APPROVED', 'admin', 'decision'],
                    ['APPROVED', 'BORROWED', 'admin', 'start'],
                ],
                'allocations' => [['lens', ['1'], 'ACTIVE'], ['media', ['1'], 'ACTIVE']],
            ],
            'return_pending' => [
                'code' => 'DEMO-LOAN-RETURN-PENDING',
                'user' => $users[1],
                'category' => 'SCHEDULED',
                'status' => 'RETURN_PENDING',
                'start' => $now->copy()->subHours(5),
                'end' => $now->copy()->addHours(4),
                'created' => $now->copy()->subDays(1),
                'decision' => $now->copy()->subHours(10),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'returned' => $now->copy()->subHour(),
                'events' => [
                    [null, 'PENDING', 'user', 'created'],
                    ['PENDING', 'APPROVED', 'admin', 'decision'],
                    ['APPROVED', 'BORROWED', 'admin', 'start'],
                    ['BORROWED', 'RETURN_PENDING', 'user', 'return'],
                ],
                'allocations' => [['tripod', ['1'], 'ACTIVE']],
            ],
            'completed' => [
                'code' => 'DEMO-LOAN-COMPLETED',
                'user' => $users[0],
                'category' => 'SCHEDULED',
                'status' => 'COMPLETED',
                'start' => $now->copy()->subDays(10),
                'end' => $now->copy()->subDays(10)->addHours(5),
                'created' => $now->copy()->subDays(12),
                'decision' => $now->copy()->subDays(12)->addHour(),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'returned' => $now->copy()->subDays(10)->addHours(5),
                'verified' => $now->copy()->subDays(10)->addHours(6),
                'events' => [
                    [null, 'PENDING', 'user', 'created'],
                    ['PENDING', 'APPROVED', 'admin', 'decision'],
                    ['APPROVED', 'BORROWED', 'admin', 'start'],
                    ['BORROWED', 'RETURN_PENDING', 'user', 'return'],
                    ['RETURN_PENDING', 'COMPLETED', 'admin', 'verified'],
                ],
                'allocations' => [['audio', ['1'], 'COMPLETED']],
            ],
            'return_issue' => [
                'code' => 'DEMO-LOAN-RETURN-ISSUE',
                'user' => $users[1],
                'category' => 'URGENT',
                'status' => 'RETURN_ISSUE',
                'start' => $now->copy()->subDays(4),
                'end' => $now->copy()->subDays(4)->addHours(5),
                'created' => $now->copy()->subDays(6),
                'decision' => $now->copy()->subDays(6)->addHour(),
                'cancelled' => null,
                'rejection' => null,
                'cancellation_reason' => null,
                'returned' => $now->copy()->subDays(4)->addHours(5),
                'verified' => $now->copy()->subDays(4)->addHours(6),
                'events' => [
                    [null, 'PENDING', 'user', 'created'],
                    ['PENDING', 'APPROVED', 'admin', 'decision'],
                    ['APPROVED', 'BORROWED', 'admin', 'start'],
                    ['BORROWED', 'RETURN_PENDING', 'user', 'return'],
                    ['RETURN_PENDING', 'RETURN_ISSUE', 'admin', 'verified'],
                ],
                'allocations' => [['light', ['1'], 'ACTIVE']],
            ],
            'rejected' => [
                'code' => 'DEMO-LOAN-REJECTED',
                'user' => $users[0],
                'category' => 'SCHEDULED',
                'status' => 'REJECTED',
                'start' => $now->copy()->addDays(2),
                'end' => $now->copy()->addDays(2)->addHours(3),
                'created' => $now->copy()->subDays(3),
                'decision' => $now->copy()->subDays(3)->addHour(),
                'cancelled' => null,
                'rejection' => 'Jadwal penggunaan tidak tersedia pada data uji.',
                'cancellation_reason' => null,
                'events' => [[null, 'PENDING', 'user', 'created'], ['PENDING', 'REJECTED', 'admin', 'decision']],
                'allocations' => [],
            ],
            'cancelled' => [
                'code' => 'DEMO-LOAN-CANCELLED',
                'user' => $users[1],
                'category' => 'SCHEDULED',
                'status' => 'CANCELLED',
                'start' => $now->copy()->addDays(10),
                'end' => $now->copy()->addDays(10)->addHours(4),
                'created' => $now->copy()->subDays(5),
                'decision' => $now->copy()->subDays(5)->addHour(),
                'cancelled' => $now->copy()->subDays(4),
                'rejection' => null,
                'cancellation_reason' => 'Contoh pembatalan untuk pengujian.',
                'events' => [
                    [null, 'PENDING', 'user', 'created'],
                    ['PENDING', 'APPROVED', 'admin', 'decision'],
                    ['APPROVED', 'CANCELLED', 'admin', 'cancelled'],
                ],
                'allocations' => [],
            ],
        ];

        $loans = [];

        foreach ($specifications as $key => $specification) {
            $loan = LoanRequest::updateOrCreate(
                ['kode_pengajuan' => $specification['code']],
                [
                    'user_id' => $specification['user']->id,
                    'kategori' => $specification['category'],
                    'waktu_mulai' => $specification['start'],
                    'waktu_selesai' => $specification['end'],
                    'catatan' => 'Data sementara untuk pengujian alur peminjaman.',
                    'status' => $specification['status'],
                    'diputuskan_oleh' => $specification['decision'] === null ? null : $admin->id,
                    'waktu_keputusan' => $specification['decision'],
                    'alasan_penolakan' => $specification['rejection'],
                    'alasan_pembatalan' => $specification['cancellation_reason'],
                    'dibatalkan_oleh' => $specification['cancelled'] === null ? null : $admin->id,
                    'waktu_pembatalan' => $specification['cancelled'],
                ],
            );

            $loans[$key] = $loan;

            foreach ($specification['events'] as [$previous, $next, $actor, $timeKey]) {
                $time = match ($timeKey) {
                    'created' => $specification['created'],
                    'decision' => $specification['decision'],
                    'start' => $specification['start'],
                    'return' => $specification['returned'],
                    'verified' => $specification['verified'],
                    'end' => $specification['end'],
                    'cancelled' => $specification['cancelled'],
                };

                $this->addLoanHistory(
                    $loan,
                    $previous,
                    $next,
                    $actor === 'admin' ? $admin : $specification['user'],
                    $time,
                );
            }

            foreach ($specification['allocations'] as [$itemKey, $unitNumbers, $allocationStatus]) {
                $detail = $loan->details()->updateOrCreate(
                    ['inventory_item_id' => $items[$itemKey]->id],
                    ['jumlah' => count($unitNumbers)],
                );

                foreach ($unitNumbers as $unitNumber) {
                    $released = $allocationStatus === 'COMPLETED';
                    $detail->allocationHistory()->updateOrCreate(
                        ['inventory_unit_id' => $units[$itemKey][$unitNumber]->id],
                        [
                            'status' => $allocationStatus,
                            'released_by' => $released ? $admin->id : null,
                            'released_at' => $released ? ($specification['verified'] ?? $specification['end']) : null,
                            'release_reason' => $released ? 'Pengembalian diverifikasi pada data uji.' : null,
                        ],
                    );
                }
            }
        }

        return $loans;
    }

    private function addLoanHistory(
        LoanRequest $loan,
        ?string $previous,
        string $next,
        User $actor,
        Carbon $time,
    ): void {
        LoanStatusHistory::firstOrCreate(
            [
                'loan_request_id' => $loan->id,
                'status_sebelumnya' => $previous,
                'status_sesudahnya' => $next,
                'diubah_oleh' => $actor->id,
            ],
            ['waktu_perubahan' => $time],
        );
    }

    /**
     * @param  array<string, LoanRequest>  $loans
     * @param  array<string, array<string, InventoryUnit>>  $units
     */
    private function seedReturns(array $loans, User $admin, array $units): void
    {
        $now = now();
        $pending = $this->createReturnRecord(
            $loans['return_pending'],
            'SUBMITTED',
            $now->copy()->subHour(),
            $now->copy()->addHours(3),
            null,
            null,
            'Pengembalian diajukan dan menunggu pemeriksaan.',
        );
        $completed = $this->createReturnRecord(
            $loans['completed'],
            'VERIFIED',
            $now->copy()->subDays(10)->addHours(5),
            $now->copy()->subDays(10)->addHours(5),
            $admin,
            $now->copy()->subDays(10)->addHours(6),
            'Kelengkapan dan kondisi barang sesuai.',
        );
        $issue = $this->createReturnRecord(
            $loans['return_issue'],
            'ISSUE_FOUND',
            $now->copy()->subDays(4)->addHours(5),
            $now->copy()->subDays(4)->addHours(5),
            $admin,
            $now->copy()->subDays(4)->addHours(6),
            'Ditemukan kerusakan ringan saat pemeriksaan.',
        );

        $this->attachReturnPhoto($pending, 'return-photos/demo-return-pending.png');
        $this->attachReturnPhoto($completed, 'return-photos/demo-return-complete.png');
        $this->attachReturnPhoto($issue, 'return-photos/demo-return-issue.png');

        $this->seedChecklist($completed, 1, [
            ['Barang sesuai pengajuan', true, null],
            ['Kelengkapan dikembalikan', true, null],
            ['Kondisi fisik layak', true, null],
        ]);
        $this->seedChecklist($issue, 1, [
            ['Barang sesuai pengajuan', true, null],
            ['Kelengkapan dikembalikan', true, null],
            ['Kondisi fisik layak', false, 'Terdapat kerusakan pada panel lampu.'],
        ]);
        $this->seedChecklist($issue, 2, [
            ['Pemeriksaan ulang kondisi fisik', false, 'Unit masih perlu perbaikan.'],
        ]);

        $this->seedInspection($completed, $units['audio']['1'], 1, 'GOOD', 'Kondisi baik dan lengkap.');
        $this->seedInspection($issue, $units['light']['1'], 1, 'MINOR_DAMAGE', 'Panel lampu retak ringan.');
        $this->seedInspection($issue, $units['light']['1'], 2, 'MINOR_DAMAGE', 'Kerusakan masih menunggu perbaikan.');
    }

    private function createReturnRecord(
        LoanRequest $loan,
        string $status,
        Carbon $submittedAt,
        Carbon $requestedAt,
        ?User $verifier,
        ?Carbon $verifiedAt,
        string $note,
    ): ReturnRecord {
        return ReturnRecord::updateOrCreate(
            ['loan_request_id' => $loan->id],
            [
                'diajukan_oleh' => $loan->user_id,
                'diverifikasi_oleh' => $verifier?->id,
                'waktu_pengajuan' => $submittedAt,
                'waktu_pengembalian_diminta' => $requestedAt,
                'waktu_verifikasi' => $verifiedAt,
                'status' => $status,
                'catatan_pengguna' => 'Contoh catatan pengembalian untuk pengujian.',
                'catatan_admin' => $note,
            ],
        );
    }

    private function attachReturnPhoto(ReturnRecord $record, string $path): void
    {
        ReturnPhoto::firstOrCreate([
            'return_record_id' => $record->id,
            'file_path' => $path,
        ]);
    }

    /**
     * @param  array<int, array{0: string, 1: bool, 2: ?string}>  $checks
     */
    private function seedChecklist(ReturnRecord $record, int $round, array $checks): void
    {
        foreach ($checks as [$name, $checked, $note]) {
            ReturnChecklistResult::firstOrCreate(
                [
                    'return_record_id' => $record->id,
                    'pemeriksaan_ke' => $round,
                    'nama_pemeriksaan' => $name,
                ],
                ['is_checked' => $checked, 'catatan' => $note],
            );
        }
    }

    private function seedInspection(
        ReturnRecord $record,
        InventoryUnit $unit,
        int $round,
        string $condition,
        string $note,
    ): void {
        ReturnUnitInspection::updateOrCreate(
            [
                'return_record_id' => $record->id,
                'inventory_unit_id' => $unit->id,
                'pemeriksaan_ke' => $round,
            ],
            ['kondisi_ditemukan' => $condition, 'catatan' => $note],
        );
    }

    /**
     * @param  array<int, User>  $users
     * @param  array<string, array<string, InventoryUnit>>  $units
     */
    private function seedOperationalRecords(array $users, User $admin, array $units): void
    {
        $now = now();
        $units['camera']['3']->update(['status' => 'MAINTENANCE']);
        $units['battery']['3']->update(['status' => 'MAINTENANCE']);
        $units['gimbal']['3']->update(['status' => 'AVAILABLE', 'kondisi' => 'GOOD']);

        $reports = [
            [
                'judul' => 'DEMO | Lensa perlu diperiksa',
                'unit' => $units['lens']['3'],
                'status' => 'OPEN',
                'handler' => null,
                'note' => null,
                'completed' => null,
            ],
            [
                'judul' => 'DEMO | Kamera cadangan tidak tersedia',
                'unit' => $units['camera']['3'],
                'status' => 'IN_PROGRESS',
                'handler' => $admin,
                'note' => 'Unit tidak tersedia sampai kondisi barang diperiksa.',
                'completed' => null,
            ],
            [
                'judul' => 'DEMO | Stabilizer selesai dikalibrasi',
                'unit' => $units['gimbal']['3'],
                'status' => 'RESOLVED',
                'handler' => $admin,
                'note' => 'Kalibrasi selesai dan unit dapat digunakan kembali.',
                'completed' => $now->copy()->subDays(7),
            ],
            [
                'judul' => 'DEMO | Laporan duplikat ditolak',
                'unit' => $units['uniform']['2'],
                'status' => 'REJECTED',
                'handler' => $admin,
                'note' => 'Laporan ini dibuat untuk menguji status ditolak.',
                'completed' => $now->copy()->subDays(2),
            ],
        ];

        foreach ($reports as $report) {
            ItemIssueReport::updateOrCreate(
                ['judul' => $report['judul']],
                [
                    'user_id' => $users[0]->id,
                    'inventory_item_id' => $report['unit']->inventory_item_id,
                    'inventory_unit_id' => $report['unit']->id,
                    'deskripsi' => 'Laporan sementara untuk pengujian alur tindak lanjut.',
                    'status' => $report['status'],
                    'ditangani_oleh' => $report['handler']?->id,
                    'catatan_tindak_lanjut' => $report['note'],
                    'waktu_selesai' => $report['completed'],
                ],
            );
        }

        $this->addLoanUnitStatus($units['camera']['1'], 'RESERVED');
        $this->addLoanUnitStatus($units['gimbal']['1'], 'RESERVED');
        $this->addLoanUnitStatus($units['lens']['1'], 'BORROWED');
        $this->addLoanUnitStatus($units['media']['1'], 'BORROWED');
        $this->addLoanUnitStatus($units['tripod']['1'], 'BORROWED');
        $units['light']['1']->update(['status' => 'AVAILABLE', 'kondisi' => 'MINOR_DAMAGE']);
    }

    private function addLoanUnitStatus(InventoryUnit $unit, string $status): void
    {
        $unit->update(['status' => $status]);
    }

    /**
     * @param  array<string, LoanRequest>  $loans
     * @param  array<int, User>  $users
     */
    private function seedCancellations(array $loans, array $users, User $admin): void
    {
        $requests = [
            [
                $loans['approved'],
                $users[1],
                'PENDING',
                null,
                null,
                null,
                'Jadwal kegiatan berubah, mohon batalkan reservasi.',
            ],
            [
                $loans['approved_cancel_rejected'],
                $users[0],
                'REJECTED',
                $admin,
                'Permohonan ditolak karena barang tetap dibutuhkan untuk kegiatan.',
                now()->subDays(1),
                'Contoh permohonan pembatalan ditolak.',
            ],
            [
                $loans['cancelled'],
                $users[1],
                'APPROVED',
                $admin,
                'Pembatalan disetujui untuk data uji.',
                now()->subDays(4),
                'Contoh permohonan pembatalan disetujui.',
            ],
        ];

        foreach ($requests as [$loan, $requester, $status, $reviewer, $reviewReason, $reviewedAt, $reason]) {
            LoanCancellationRequest::updateOrCreate(
                ['loan_request_id' => $loan->id],
                [
                    'requested_by' => $requester->id,
                    'reason' => $reason,
                    'status' => $status,
                    'reviewed_by' => $reviewer?->id,
                    'review_reason' => $reviewReason,
                    'reviewed_at' => $reviewedAt,
                ],
            );
        }
    }

    /**
     * @param  array<string, LoanRequest>  $loans
     * @param  array<int, User>  $users
     */
    private function seedComments(array $loans, array $users): void
    {
        Comment::firstOrCreate([
            'loan_request_id' => $loans['pending']->id,
            'user_id' => $users[0]->id,
            'isi' => 'Mohon konfirmasi ketersediaan sebelum kegiatan dimulai.',
        ]);

        Comment::firstOrCreate([
            'loan_request_id' => $loans['approved']->id,
            'user_id' => $users[1]->id,
            'isi' => 'Reservasi sudah diterima, terima kasih.',
        ]);
    }

    private function seedAnnouncements(User $admin): Announcement
    {
        $imageUrl = route('announcements.images.show', ['filename' => 'demo-inventory-announcement.png']);
        $body = AnnouncementHtmlSanitizer::clean(
            '<p>Informasi sementara untuk pengujian halaman pengumuman.</p>'
            .'<p><img src="'.e($imageUrl).'" alt="Gambar demo pengumuman"></p>'
            .'<p>Pengumuman ini dibuat oleh DemoDataSeeder dan dapat diubah atau dihapus setelah pengujian.</p>',
        );

        $published = Announcement::updateOrCreate(
            ['judul' => '[DATA UJI] Informasi penggunaan inventaris'],
            [
                'isi' => $body,
                'kategori' => 'INFORMASI',
                'is_pinned' => true,
                'dibuat_oleh' => $admin->id,
                'status' => 'PUBLISHED',
                'published_at' => now()->subDay(),
            ],
        );

        Announcement::updateOrCreate(
            ['judul' => '[DATA UJI] Pengumuman nonaktif'],
            [
                'isi' => '<p>Contoh pengumuman nonaktif untuk menguji filter status.</p>',
                'kategori' => 'KEBIJAKAN',
                'is_pinned' => false,
                'dibuat_oleh' => $admin->id,
                'status' => 'INACTIVE',
                'published_at' => null,
            ],
        );

        return $published;
    }

    /**
     * @param  array<string, InventoryItem>  $items
     * @param  array<string, LoanRequest>  $loans
     */
    private function seedAuditLogs(
        User $admin,
        User $superAdmin,
        array $items,
        array $loans,
        Announcement $announcement,
    ): void {
        $adminTermId = ManagerTerm::query()
            ->where('user_id', $admin->id)
            ->whereNull('ended_at')
            ->value('id');
        $superAdminTermId = ManagerTerm::query()
            ->where('user_id', $superAdmin->id)
            ->whereNull('ended_at')
            ->value('id');

        $entries = [
            [$admin, $adminTermId, 'CREATE', 'InventoryItem', $items['camera']->id, ['nama' => $items['camera']->nama]],
            [$admin, $adminTermId, 'APPROVE', 'LoanRequest', $loans['approved']->id, ['status' => 'APPROVED']],
            [$superAdmin, $superAdminTermId, 'CREATE', 'Announcement', $announcement->id, ['judul' => $announcement->judul]],
        ];

        foreach ($entries as [$actor, $managerTermId, $action, $entityType, $entityId, $newValue]) {
            AuditLog::firstOrCreate(
                [
                    'actor_id' => $actor->id,
                    'aksi' => $action,
                    'jenis_entitas' => $entityType,
                    'entity_id' => $entityId,
                ],
                [
                    'manager_term_id' => $managerTermId,
                    'old_value' => null,
                    'new_value' => $newValue,
                ],
            );
        }
    }

    /**
     * @param  array<string, LoanRequest>  $loans
     */
    private function seedNotifications(User $user, User $admin, array $loans): void
    {
        $this->upsertNotification(
            '6f0aeac8-3df0-4b2f-97fb-4c64b826f001',
            $user,
            'Pengajuan menunggu persetujuan',
            'Pengajuan '.$loans['pending']->kode_pengajuan.' menunggu pemeriksaan Korlab.',
            'loan_submitted',
            $loans['pending']->id,
        );

        $this->upsertNotification(
            '6f0aeac8-3df0-4b2f-97fb-4c64b826f002',
            $admin,
            'Permohonan pembatalan pengajuan',
            'Pengajuan '.$loans['approved']->kode_pengajuan.' meminta pembatalan dan menunggu keputusan Korlab.',
            'loan_cancellation_requested',
            $loans['approved']->id,
        );
    }

    private function upsertNotification(
        string $id,
        User $recipient,
        string $title,
        string $message,
        string $type,
        int $loanRequestId,
    ): void {
        DB::table('notifications')->updateOrInsert(
            ['id' => $id],
            [
                'type' => LoanRequestNotification::class,
                'notifiable_type' => User::class,
                'notifiable_id' => $recipient->id,
                'data' => json_encode([
                    'title' => $title,
                    'message' => $message,
                    'type' => $type,
                    'loan_request_id' => $loanRequestId,
                ], JSON_THROW_ON_ERROR),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }

    private function copyDemoImages(): void
    {
        $images = [
            ['public', 'return-photos/demo-return-pending.png', public_path('images/ent-mark.png')],
            ['public', 'return-photos/demo-return-complete.png', public_path('images/ent-logo.png')],
            ['public', 'return-photos/demo-return-issue.png', public_path('images/ent-mark.png')],
            ['local', 'announcements/demo-inventory-announcement.png', public_path('images/ent-mark.png')],
        ];

        foreach ($images as [$diskName, $destination, $source]) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($destination)) {
                continue;
            }

            $contents = file_get_contents($source);

            if ($contents === false || ! $disk->put($destination, $contents)) {
                throw new RuntimeException("Gambar data uji gagal disalin ke '{$destination}'.");
            }
        }
    }
}
