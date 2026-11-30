<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryUnit;
use App\Models\ItemIssueReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemIssueReportController extends Controller
{
    public function index(Request $request): View
    {
        $isManager = $request->user()->roles()->whereIn('nama', ['ADMIN', 'SUPER_ADMIN'])->exists();
        $canManage = $request->user()->roles()->where('nama', 'ADMIN')->exists();
        $canSubmit = $request->user()->roles()->where('nama', 'USER')->exists();
        $baseQuery = ItemIssueReport::query();

        if (! $isManager) {
            $baseQuery->where('user_id', $request->user()->getAuthIdentifier());
        }

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $query = (clone $baseQuery)->with(['user.member', 'item', 'unit', 'handler.member']);

        if ($request->filled('q')) {
            $search = trim((string) $request->query('q'));
            $query->where(function ($builder) use ($search): void {
                $builder->where('judul', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%')
                    ->orWhereHas('item', fn ($itemQuery) => $itemQuery
                        ->where('nama', 'like', '%'.$search.'%')
                        ->orWhere('kode_item', 'like', '%'.$search.'%'))
                    ->orWhereHas('unit', fn ($unitQuery) => $unitQuery
                        ->where('kode_unit', 'like', '%'.$search.'%'));
            });
        }

        if (\in_array($request->query('status'), ['OPEN', 'IN_PROGRESS', 'RESOLVED', 'REJECTED'], true)) {
            $query->where('status', $request->query('status'));
        }

        return view('item-issues.index', [
            'reports' => $query->latest()->paginate(15)->withQueryString(),
            'statusCounts' => $statusCounts,
            'canManage' => $canManage,
            'canSubmit' => $canSubmit,
        ]);
    }

    public function create(): View
    {
        return view('item-issues.create', ['items' => InventoryItem::where('status', 'ACTIVE')->orderBy('nama')->get(), 'units' => InventoryUnit::with('inventoryItem')->whereIn('status', ['AVAILABLE', 'BORROWED', 'MAINTENANCE'])->get()]);
    }

    public function store(Request $r): RedirectResponse
    {
        $d = $r->validate(['inventory_item_id' => ['required', 'exists:inventory_items,id'], 'inventory_unit_id' => ['nullable', 'exists:inventory_units,id'], 'judul' => ['required', 'string', 'max:160'], 'deskripsi' => ['required', 'string', 'max:3000']]);
        if (! empty($d['inventory_unit_id']) && ! InventoryUnit::whereKey($d['inventory_unit_id'])->where('inventory_item_id', $d['inventory_item_id'])->exists()) {
            return back()->withErrors(['inventory_unit_id' => 'Unit tidak sesuai dengan jenis barang.'])->withInput();
        }

        $d['user_id'] = $r->user()->getAuthIdentifier();
        $report = ItemIssueReport::create($d);
        $this->writeAudit('CREATE', 'ItemIssueReport', $report->getKey(), null, $report->toArray());

        return redirect()->route('item-issues.index')->with('success', 'Laporan masalah barang berhasil dikirim.');
    }

    public function update(Request $request, ItemIssueReport $itemIssue): RedirectResponse
    {
        abort_unless($request->user()->roles()->where('nama', 'ADMIN')->exists(), 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(['OPEN', 'IN_PROGRESS', 'RESOLVED', 'REJECTED'])],
            'catatan_tindak_lanjut' => ['nullable', 'string', 'max:3000'],
        ]);
        $data['ditangani_oleh'] = $request->user()->id;
        $data['waktu_selesai'] = \in_array($data['status'], ['RESOLVED', 'REJECTED'], true) ? now() : null;
        $itemIssue->update($data);
        $this->writeAudit('UPDATE', 'ItemIssueReport', $itemIssue->getKey(), null, $itemIssue->fresh()->toArray());

        return back()->with('success', 'Tindak lanjut laporan diperbarui.');
    }
}
