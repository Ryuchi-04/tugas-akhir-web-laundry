<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminReportManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_report_aggregates_transactions_income_and_orders_for_selected_period(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Report Customer');

        $finishedOrder = $this->createOrder($customer, '2099-06-05', Order::STATUS_DONE);
        $paidTransfer = $this->createPayment($finishedOrder, Payment::STATUS_PAID, Payment::METHOD_TRANSFER, 12000, '2099-06-10 10:00:00');
        $waitingCash = $this->createPayment($finishedOrder, Payment::STATUS_WAITING, Payment::METHOD_CASH, 4000, '2099-06-12 11:00:00');

        $washingOrder = $this->createOrder($customer, '2099-06-20', Order::STATUS_WASHING);
        $paidCash = $this->createPayment($washingOrder, Payment::STATUS_PAID, Payment::METHOD_CASH, 8000, '2099-06-22 12:00:00');

        $outOfPeriodOrder = $this->createOrder($customer, '2099-05-30', Order::STATUS_CANCELLED);
        $outOfPeriodPayment = $this->createPayment($outOfPeriodOrder, Payment::STATUS_PAID, Payment::METHOD_TRANSFER, 25000, '2099-06-15 09:00:00');
        $afterPeriodPayment = $this->createPayment($washingOrder, Payment::STATUS_PAID, Payment::METHOD_TRANSFER, 30000, '2099-07-01 09:00:00');

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'start_date' => '2099-06-01',
                'end_date' => '2099-06-30',
            ]))
            ->assertOk()
            ->assertSee('Total transaksi')
            ->assertViewHas('totalTransactions', 4)
            ->assertViewHas('totalIncome', fn ($income) => (float) $income === 45000.0)
            ->assertViewHas('totalOrders', 2)
            ->assertSee('Total pesanan')
            ->assertSee($paidTransfer->transaction_number)
            ->assertSee($waitingCash->transaction_number)
            ->assertSee($paidCash->transaction_number)
            ->assertSee($outOfPeriodPayment->transaction_number)
            ->assertDontSee($afterPeriodPayment->transaction_number)
            ->assertSee('Rp 37.000')
            ->assertSee('Rp 8.000')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('admin/reports/print');

        $this->get(route('admin.reports.print', [
            'start_date' => '2099-06-01',
            'end_date' => '2099-06-30',
        ]))
            ->assertOk()
            ->assertViewHas('printMode', true)
            ->assertViewHas('payments', fn ($payments) => $payments->count() === 4)
            ->assertSee('window.print()', false);
    }

    public function test_report_defaults_to_all_periods_and_lists_all_payment_statuses(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $waitingPayment = $this->createPayment(
            $this->createOrder($customer, '2099-08-03', Order::STATUS_PENDING),
            Payment::STATUS_WAITING,
            Payment::METHOD_TRANSFER,
            9000,
            '2099-08-03 14:15:00'
        );
        $rejectedPayment = $this->createPayment(
            $this->createOrder($customer, '2099-08-04', Order::STATUS_CANCELLED),
            Payment::STATUS_REJECTED,
            Payment::METHOD_CASH,
            5000,
            '2099-08-04 15:15:00'
        );

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Semua periode')
            ->assertSee($waitingPayment->transaction_number)
            ->assertSee($rejectedPayment->transaction_number)
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Ditolak');
    }

    public function test_report_date_filters_are_validated_and_end_date_cannot_precede_start_date(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $this->actingAs($admin)
            ->from(route('admin.reports.index'))
            ->get(route('admin.reports.index', [
                'start_date' => '2026-06-20',
                'end_date' => '2026-06-01',
            ]))
            ->assertRedirect(route('admin.reports.index'))
            ->assertSessionHasErrors('end_date');

        $this->get(route('admin.reports.index', [
            'start_date' => 'not-a-date',
            'end_date' => '2026-06-30',
        ]))
            ->assertRedirect(route('admin.reports.index'))
            ->assertSessionHasErrors('start_date');
    }

    public function test_only_admin_can_access_report_page(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->get(route('admin.reports.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.reports.index'))
            ->assertForbidden();

        $this->get(route('admin.reports.print'))
            ->assertForbidden();
    }

    public function test_report_transactions_are_paginated_and_keep_date_filters(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $uniqueToken = Str::upper(Str::random(8));

        for ($index = 0; $index < 16; $index++) {
            $order = $this->createOrder($customer, '2099-09-01', Order::STATUS_WASHING, $uniqueToken . '-' . $index);
            $this->createPayment($order, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER, 1000, '2099-09-01 10:00:00');
        }

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'start_date' => '2099-09-01',
                'end_date' => '2099-09-30',
            ]))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('admin.reports.index', [
            'start_date' => '2099-09-01',
            'end_date' => '2099-09-30',
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee($uniqueToken . '-0');

        $this->get(route('admin.reports.print', [
            'start_date' => '2099-09-01',
            'end_date' => '2099-09-30',
        ]))
            ->assertOk()
            ->assertViewHas('payments', fn ($payments) => $payments->count() === 16);
    }

    private function createPayment(
        Order $order,
        string $status,
        string $method,
        float $amount,
        string $paymentDate
    ): Payment {
        return Payment::create([
            'order_id' => $order->id,
            'payment_method' => $method,
            'amount' => $amount,
            'payment_date' => $paymentDate,
            'payment_status' => $status,
        ]);
    }

    private function createOrder(
        User $customer,
        string $orderDate,
        string $status,
        ?string $invoice = null
    ): Order {
        return Order::create([
            'invoice_number' => 'INV-REPORT-' . ($invoice ?? Str::upper(Str::random(12))),
            'user_id' => $customer->id,
            'order_date' => $orderDate,
            'estimated_completion' => $orderDate,
            'total_price' => 40000,
            'payment_status' => Order::PAY_WAITING,
            'order_status' => $status,
        ]);
    }

    private function createUser(string $role, ?string $name = null): User
    {
        return User::create([
            'name' => $name ?? 'Report ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'report-password-123',
            'phone' => '081234567890',
            'address' => 'Test address',
            'role' => $role,
        ]);
    }
}
