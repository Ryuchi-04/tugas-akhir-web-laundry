<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerTransactionHistoryTest extends TestCase
{
    use DatabaseTransactions;

    public function test_customer_can_search_their_transactions_and_filter_payment_status(): void
    {
        $customer = $this->createUser();
        $waitingPayment = $this->createPayment($customer, Payment::STATUS_WAITING, 'Pakaian Reguler');
        $paidPayment = $this->createPayment($customer, Payment::STATUS_PAID, 'Cuci Setrika');
        $otherPayment = $this->createPayment($this->createUser(), Payment::STATUS_PAID, 'Laundry Pelanggan Lain');

        $response = $this->actingAs($customer)->get(route('customer.history', [
            'search' => $waitingPayment->order->invoice_number,
            'status' => Payment::STATUS_WAITING,
        ]));

        $response->assertOk()
            ->assertSee($waitingPayment->transaction_number)
            ->assertSee('Pakaian Reguler')
            ->assertDontSee($paidPayment->order->invoice_number)
            ->assertDontSee($otherPayment->order->invoice_number);

        $this->get(route('customer.history', ['search' => $paidPayment->transaction_number]))
            ->assertOk()
            ->assertSee($paidPayment->order->invoice_number)
            ->assertDontSee($waitingPayment->order->invoice_number);

        $this->get(route('customer.history', ['search' => 'Cuci Setrika']))
            ->assertOk()
            ->assertSee($paidPayment->order->invoice_number)
            ->assertDontSee($waitingPayment->order->invoice_number);
    }

    public function test_customer_can_open_only_their_own_transaction_details(): void
    {
        $customer = $this->createUser();
        $payment = $this->createPayment($customer, Payment::STATUS_PAID, 'Detail Laundry');
        $otherPayment = $this->createPayment($this->createUser(), Payment::STATUS_PAID, 'Transaksi Pribadi');

        $this->actingAs($customer)
            ->get(route('customer.transactions.show', $payment))
            ->assertOk()
            ->assertSee($payment->transaction_number)
            ->assertSee($payment->order->invoice_number)
            ->assertSee('Detail Laundry')
            ->assertSee('Tunai')
            ->assertSee($customer->name)
            ->assertSee('Lunas');

        $this->get(route('customer.history.show', $payment))
            ->assertOk()
            ->assertSee(route('customer.history'));

        $this->get(route('customer.transactions.show', $otherPayment))
            ->assertNotFound();
    }

    public function test_customer_transactions_route_searches_and_filters_order_payment_statuses(): void
    {
        $customer = $this->createUser();
        $waitingPayment = $this->createPayment($customer, Payment::STATUS_WAITING, 'Menunggu');
        $paidPayment = $this->createPayment($customer, Payment::STATUS_PAID, 'Lunas');
        $rejectedPayment = $this->createPayment($customer, Payment::STATUS_REJECTED, 'Ditolak');

        $this->actingAs($customer)
            ->get(route('customer.transactions.index', [
                'search' => $waitingPayment->transaction_number,
                'status' => Order::PAY_WAITING,
            ]))
            ->assertOk()
            ->assertSee($waitingPayment->transaction_number)
            ->assertDontSee($paidPayment->transaction_number)
            ->assertSee(route('customer.transactions.index'));

        $this->get(route('customer.transactions.index', ['status' => Order::PAY_UNPAID]))
            ->assertOk()
            ->assertSee($rejectedPayment->transaction_number)
            ->assertSee('Belum Dibayar')
            ->assertDontSee($paidPayment->transaction_number);

        $this->get(route('customer.transactions.index', ['status' => Payment::STATUS_REJECTED]))
            ->assertOk()
            ->assertSee($rejectedPayment->transaction_number)
            ->assertDontSee($waitingPayment->transaction_number);

        $this->get(route('customer.transactions.index', ['search' => $paidPayment->order->invoice_number]))
            ->assertOk()
            ->assertSee($paidPayment->transaction_number)
            ->assertDontSee($waitingPayment->transaction_number);
    }

    public function test_customer_transactions_routes_require_customer_authentication(): void
    {
        $this->get(route('customer.transactions.index'))
            ->assertRedirect(route('login'));

        $admin = $this->createUser(User::ROLE_ADMIN);
        $this->actingAs($admin)
            ->get(route('customer.transactions.index'))
            ->assertForbidden();
    }

    public function test_transaction_history_is_paginated(): void
    {
        $customer = $this->createUser();
        $payments = [];

        for ($index = 0; $index < 11; $index++) {
            $payments[] = $this->createPayment(
                $customer,
                Payment::STATUS_PAID,
                'Layanan ' . $index,
                now()->subMinutes($index)
            );
        }

        $this->actingAs($customer)
            ->get(route('customer.transactions.index', [
                'search' => 'Layanan',
                'status' => Payment::STATUS_PAID,
            ]))
            ->assertOk()
            ->assertSee('page=2')
            ->assertSee('search=Layanan')
            ->assertSee('status=lunas')
            ->assertDontSee($payments[10]->order->invoice_number);

        $this->get(route('customer.transactions.index', [
            'search' => 'Layanan',
            'status' => Payment::STATUS_PAID,
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee($payments[10]->order->invoice_number);

        $this->get(route('customer.history'))
            ->assertOk();
    }

    private function createUser(string $role = User::ROLE_CUSTOMER): User
    {
        return User::create([
            'name' => 'Pelanggan ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => Str::random(20),
            'role' => $role,
        ]);
    }

    private function createPayment(
        User $user,
        string $status,
        string $serviceName,
        ?\Illuminate\Support\Carbon $paymentDate = null
    ): Payment {
        $service = Service::create([
            'service_name' => $serviceName . ' ' . Str::random(6),
            'description' => 'Layanan untuk pengujian.',
            'price' => 10000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
        $orderPaymentStatus = match ($status) {
            Payment::STATUS_PAID => Order::PAY_PAID,
            Payment::STATUS_REJECTED => Order::PAY_UNPAID,
            default => Order::PAY_WAITING,
        };
        $order = Order::create([
            'invoice_number' => 'INV-TEST-' . Str::upper(Str::random(18)),
            'user_id' => $user->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 20000,
            'payment_status' => $orderPaymentStatus,
            'order_status' => Order::STATUS_ACCEPTED,
        ]);
        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 10000,
            'subtotal' => 20000,
        ]);

        return Payment::create([
            'order_id' => $order->id,
            'payment_method' => Payment::METHOD_CASH,
            'amount' => 20000,
            'payment_date' => $paymentDate ?? now(),
            'payment_status' => $status,
        ]);
    }
}
