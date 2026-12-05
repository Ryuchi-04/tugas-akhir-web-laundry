<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($filters['search'] ?? '');

        $customers = User::customers()
            ->withCount('orders')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'filters'));
    }

    public function create(): View
    {
        return view('admin.customers.create', ['customer' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCustomer($request, null, true);
        $data['role'] = User::ROLE_CUSTOMER;

        $customer = User::create($data);

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('status', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(User $customer): View
    {
        $customer = $this->findCustomer($customer)
            ->loadCount('orders');
        $orders = $customer->orders()
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.customers.show', compact('customer', 'orders'));
    }

    public function edit(User $customer): View
    {
        return view('admin.customers.edit', [
            'customer' => $this->findCustomer($customer),
        ]);
    }

    public function update(Request $request, User $customer): RedirectResponse
    {
        $customer = $this->findCustomer($customer);
        $data = $this->validatedCustomer($request, $customer, false);
        $password = $data['password'] ?? null;
        unset($data['password']);

        $customer->fill($data);
        if ($password !== null && $password !== '') {
            $customer->password = $password;
        }
        $customer->save();

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('status', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(User $customer): RedirectResponse
    {
        $customerId = $customer->getKey();
        $deleted = DB::transaction(function () use ($customerId): bool {
            $customer = User::customers()
                ->whereKey($customerId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($customer->orders()->exists()) {
                return false;
            }

            $customer->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.customers.show', $customerId)
                ->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki riwayat pesanan.');
        }

        return redirect()
            ->route('admin.customers.index')
            ->with('status', 'Data pelanggan berhasil dihapus.');
    }

    /**
     * @return array{name: string, email: string, phone: string, address: string, password: string|null}
     */
    private function validatedCustomer(Request $request, ?User $customer, bool $passwordRequired): array
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $emailRule = Rule::unique('users', 'email');
        if ($customer !== null) {
            $emailRule->ignore($customer->getKey());
        }

        $passwordRules = $passwordRequired
            ? ['required', 'string', 'confirmed', Password::min(8)]
            : ['nullable', 'string', 'confirmed', Password::min(8)];

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'phone' => ['required', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'address' => ['required', 'string', 'max:500'],
            'password' => $passwordRules,
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid (contoh: 081234567890).',
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat maksimal 500 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
    }

    private function findCustomer(User $user): User
    {
        return User::customers()->whereKey($user->getKey())->firstOrFail();
    }
}
