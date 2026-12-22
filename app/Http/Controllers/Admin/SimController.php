<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SimStatus;
use App\Enums\SimType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSimRequest;
use App\Http\Requests\Admin\UpdateSimRequest;
use App\Models\Category;
use App\Models\ServicePackage;
use App\Models\Sim;
use App\Models\Warehouse;
use App\Support\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SimController extends Controller
{
    public function index(Request $request): View
    {
        $sims = Sim::query()
            ->with(['category:id,name', 'warehouse:id,name'])
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                ->where('phone_number', 'like', '%'.$request->string('q')->replace(['.', ' '], '')->toString().'%')
                ->orWhere('sku', 'like', '%'.$request->string('q')->toString().'%')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->integer('warehouse_id')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.sims.index', [
            'sims' => $sims,
            'statuses' => SimStatus::cases(),
            'warehouses' => Warehouse::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        return view('admin.sims.create', $this->formData());
    }

    public function store(StoreSimRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();
        $data['prefix'] = substr($data['phone_number'], 0, 3);
        $data = $this->mergePackageData($data);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $sim = Sim::create($data);
        $auditLogger->log($request, 'created', $sim, newValues: $sim->toArray());

        return redirect()->route('admin.sims.index')->with('success', 'Đã thêm SIM mới vào kho.');
    }

    public function show(Sim $sim): View
    {
        $sim->load(['category', 'warehouse', 'servicePackage', 'inventoryTransactions.performer']);

        return view('admin.sims.show', compact('sim'));
    }

    public function edit(Sim $sim): View
    {
        return view('admin.sims.edit', [...$this->formData(), 'sim' => $sim]);
    }

    public function update(UpdateSimRequest $request, Sim $sim, AuditLogger $auditLogger): RedirectResponse
    {
        $oldValues = $sim->toArray();
        $data = $request->validated();
        $data['prefix'] = substr($data['phone_number'], 0, 3);
        $data = $this->mergePackageData($data);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $sim->update($data);
        $auditLogger->log($request, 'updated', $sim, $oldValues, $sim->fresh()->toArray());

        return redirect()->route('admin.sims.index')->with('success', 'Thông tin SIM đã được cập nhật.');
    }

    public function destroy(Request $request, Sim $sim, AuditLogger $auditLogger): RedirectResponse
    {
        abort_if($sim->status === SimStatus::Sold, 422, 'Không thể xóa SIM đã bán.');
        $auditLogger->log($request, 'deleted', $sim, $sim->toArray());
        $sim->delete();

        return back()->with('success', 'Đã chuyển SIM vào thùng rác.');
    }

    /** @return array<string, mixed> */
    private function formData(): array
    {
        return [
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'warehouses' => Warehouse::where('is_active', true)->orderBy('name')->get(),
            'simTypes' => SimType::cases(),
            'statuses' => SimStatus::cases(),
            'patterns' => ['Tam hoa', 'Tứ quý', 'Ngũ quý', 'Lộc phát', 'Thần tài', 'Tiến lên', 'Gánh đảo', 'Dễ nhớ'],
            'servicePackages' => ServicePackage::query()->where('is_active', true)->orderBy('price')->get(),
        ];
    }

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>
     */
    private function mergePackageData(array $data): array
    {
        if (empty($data['service_package_id'])) {
            return $data;
        }

        $package = ServicePackage::query()->findOrFail($data['service_package_id']);
        $data['package_name'] = $package->code;
        $data['data_allowance'] = $package->data_benefit;
        $data['commitment_months'] = $package->commitment_months;
        $data['monthly_fee'] = $package->price;

        return $data;
    }
}
