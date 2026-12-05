<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($filters['search'] ?? '');

        $services = Service::query()
            ->withCount('orderDetails')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('service_name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('service_name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services', 'filters'));
    }

    public function create(): View
    {
        return view('admin.services.create', ['service' => new Service()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedService($request);
        $data['is_active'] = $request->boolean('is_active');

        $service = Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validatedService($request);
        $data['is_active'] = $request->boolean('is_active');

        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $serviceId = $service->getKey();
        $deleted = DB::transaction(function () use ($serviceId): bool {
            $service = Service::query()
                ->whereKey($serviceId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($service->orderDetails()->exists()) {
                return false;
            }

            $service->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan dalam pesanan. Nonaktifkan layanan jika tidak lagi tersedia.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'Layanan berhasil dihapus.');
    }

    private function validatedService(Request $request): array
    {
        return $request->validate([
            'service_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'unit' => ['required', Rule::in(array_keys(Service::UNITS))],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.max' => 'Nama layanan maksimal 100 karakter.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'price.required' => 'Harga layanan wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.decimal' => 'Harga maksimal memiliki 2 angka di belakang koma.',
            'price.min' => 'Harga layanan harus lebih besar dari 0.',
            'price.max' => 'Harga layanan melebihi batas maksimum.',
            'unit.required' => 'Satuan layanan wajib dipilih.',
            'unit.in' => 'Satuan layanan tidak valid.',
            'estimated_days.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimated_days.integer' => 'Estimasi pengerjaan harus berupa bilangan bulat.',
            'estimated_days.min' => 'Estimasi pengerjaan minimal 1 hari.',
            'estimated_days.max' => 'Estimasi pengerjaan melebihi batas maksimum.',
            'is_active.required' => 'Status layanan wajib ditentukan.',
            'is_active.boolean' => 'Status layanan tidak valid.',
        ]);
    }
}
