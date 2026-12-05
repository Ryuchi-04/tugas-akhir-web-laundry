<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPaymentManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_search_payments_and_filter_status_and_method(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Payment Search Customer');
        $waitingPayment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER);
        $paidPayment = $this->createPayment($customer, Payment::STATUS_PAID, Payment::METHOD_CASH);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', [
                'search' => $waitingPayment->transaction_number,
                'status' => Payment::STATUS_WAITING,
                'method' => Payment::METHOD_TRANSFER,
            ]))
            ->assertOk()
            ->assertSee($waitingPayment->transaction_number)
            ->assertSee($waitingPayment->order->invoice_number)
            ->assertSee($customer->name)
            ->assertDontSee($paidPayment->transaction_number);

        $this->get(route('admin.payments.index', ['search' => $paidPayment->order->invoice_number]))
            ->assertOk()
            ->assertSee($paidPayment->transaction_number)
            ->assertDontSee($waitingPayment->transaction_number);

        $this->get(route('admin.payments.index', ['search' => 'Payment Search Customer']))
            ->assertOk()
            ->assertSee($waitingPayment->transaction_number)
            ->assertSee($paidPayment->transaction_number);
    }

    public function test_admin_payment_detail_shows_order_customer_and_related_payment_history(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Payment Detail Customer');
        $payment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER);
        $relatedPayment = $this->createPayment(
            $customer,
            Payment::STATUS_REJECTED,
            Payment::METHOD_CASH,
            $payment->order
        );

        $this->actingAs($admin)
            ->get(route('admin.payments.show', $payment))
            ->assertOk()
            ->assertSee($payment->transaction_number)
            ->assertSee($relatedPayment->transaction_number)
            ->assertSee($payment->order->invoice_number)
            ->assertSee($customer->name)
            ->assertSee('Transfer')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Konfirmasi Lunas')
            ->assertSee('Tolak Pembayaran')
            ->assertSee('data-confirm="Konfirmasi pembayaran sebesar', false);
    }

    public function test_only_admin_can_access_payment_routes(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $payment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER);

        $this->get(route('admin.payments.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.payments.index'))
            ->assertForbidden();

        $this->get(route('admin.payments.show', $payment))
            ->assertForbidden();

        $this->patch(route('admin.payments.status.update', $payment), ['status' => Payment::STATUS_PAID])
            ->assertForbidden();
    }

    public function test_approving_payment_updates_status_and_order_summary_without_changing_amount(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $payment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER, null, 16000);

        $this->actingAs($admin)
            ->patch(route('admin.payments.status.update', $payment), ['status' => Payment::STATUS_PAID])
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('status', 'Pembayaran berhasil dikonfirmasi.');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'amount' => '16000.00',
            'payment_status' => Payment::STATUS_PAID,
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $payment->order_id,
            'payment_status' => Order::PAY_PAID,
            'order_status' => Order::STATUS_WASHING,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.history.show', $payment))
            ->assertOk()
            ->assertSee('Lunas');
    }

    public function test_rejected_payment_does_not_mark_completed_order_paid(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $payment = $this->createPayment(
            $customer,
            Payment::STATUS_WAITING,
            Payment::METHOD_TRANSFER,
            null,
            16000,
            Order::STATUS_DONE
        );

        $this->actingAs($admin)
            ->patch(route('admin.payments.status.update', $payment), ['status' => Payment::STATUS_REJECTED])
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('status', 'Pembayaran berhasil ditolak.');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'amount' => '16000.00',
            'payment_status' => Payment::STATUS_REJECTED,
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $payment->order_id,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => Order::STATUS_DONE,
        ]);
    }

    public function test_partial_paid_amount_does_not_mark_order_fully_paid_and_processed_payments_are_immutable(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $payment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER, null, 5000);

        $this->actingAs($admin)
            ->patch(route('admin.payments.status.update', $payment), ['status' => Payment::STATUS_PAID])
            ->assertRedirect(route('admin.payments.show', $payment));

        $this->assertDatabaseHas('orders', [
            'id' => $payment->order_id,
            'payment_status' => Order::PAY_UNPAID,
        ]);

        $this->patch(route('admin.payments.status.update', $payment), ['status' => Payment::STATUS_REJECTED])
            ->assertRedirect(route('admin.payments.show', $payment))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'amount' => '5000.00',
            'payment_status' => Payment::STATUS_PAID,
        ]);
    }

    public function test_order_is_marked_paid_only_when_multiple_confirmed_payments_reach_total(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer);
        $alreadyPaid = $this->createPayment($customer, Payment::STATUS_PAID, Payment::METHOD_CASH, $order, 8000);
        $waitingPayment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER, $order, 8000);

        $this->actingAs($admin)
            ->patch(route('admin.payments.status.update', $waitingPayment), ['status' => Payment::STATUS_PAID])
            ->assertRedirect(route('admin.payments.show', $waitingPayment));

        $this->assertDatabaseHas('payments', [
            'id' => $alreadyPaid->id,
            'amount' => '8000.00',
            'payment_status' => Payment::STATUS_PAID,
        ]);
        $this->assertDatabaseHas('payments', [
            'id' => $waitingPayment->id,
            'amount' => '8000.00',
            'payment_status' => Payment::STATUS_PAID,
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAY_PAID,
        ]);
    }

    public function test_payment_cannot_be_confirmed_when_it_exceeds_the_remaining_order_balance(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer);
        $this->createPayment($customer, Payment::STATUS_PAID, Payment::METHOD_CASH, $order, 12000);
        $waitingPayment = $this->createPayment($customer, Payment::STATUS_WAITING, Payment::METHOD_TRANSFER, $order, 5000);

        $this->actingAs($admin)
            ->patch(route('admin.payments.status.update', $waitingPayment), ['status' => Payment::STATUS_PAID])
            ->assertRedirect(route('admin.payments.show', $waitingPayment))
            ->assertSessionHas('error', 'Pembayaran tidak dapat dikonfirmasi karena jumlahnya melebihi sisa tagihan.');

        $this->assertDatabaseHas('payments', [
            'id' => $waitingPayment->id,
            'amount' => '5000.00',
            'payment_status' => Payment::STATUS_WAITING,
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => Order::PAY_WAITING,
        ]);
    }

    public function test_payment_list_is_paginated_and_preserves_filters(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $token = Str::upper(Str::random(8));
        $payments = [];

        for ($index = 0; $index < 16; $index++) {
            $order = $this->createOrder($customer, 'PAY-' . $token . '-' . $index);
            $payments[] = $this->createPayment(
                $customer,
                Payment::STATUS_WAITING,
                Payment::METHOD_TRANSFER,
                $order
            );
        }

        $this->actingAs($admin)
            ->get(route('admin.payments.index', [
                'search' => 'PAY-' . $token,
                'status' => Payment::STATUS_WAITING,
                'method' => Payment::METHOD_TRANSFER,
            ]))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('admin.payments.index', [
            'search' => 'PAY-' . $token,
            'status' => Payment::STATUS_WAITING,
            'method' => Payment::METHOD_TRANSFER,
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee($payments[0]->transaction_number);
    }

    private function createPayment(
        User $customer,
        string $status,
        string $method,
        ?Order $order = null,
        float $amount = 16000,
        string $orderStatus = Order::STATUS_WASHING
    ): Payment {
        $order = $order ?? $this->createOrder($customer, null, $orderStatus);

        return Payment::create([
            'order_id' => $order->id,
            'payment_method' => $method,
            'amount' => $amount,
            'payment_date' => now(),
            'payment_status' => $status,
        ]);
    }

    private function createOrder(
        User $customer,
        ?string $invoice = null,
        string $orderStatus = Order::STATUS_WASHING
    ): Order {
        return Order::create([
            'invoice_number' => $invoice ?? 'INV-TEST-' . Str::upper(Str::random(18)),
            'user_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 16000,
            'payment_status' => Order::PAY_WAITING,
            'order_status' => $orderStatus,
        ]);
    }

    private function createUser(string $role, ?string $name = null): User
    {
        return User::create([
            'name' => $name ?? 'Test ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password-123',
            'phone' => '081234567890',
            'address' => 'Test address',
            'role' => $role,
        ]);
    }
}
