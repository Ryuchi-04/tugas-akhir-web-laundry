<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Membuat ±40 transaksi contoh selama ~5 bulan terakhir.
 * Memakai seed acak tetap agar hasilnya konsisten setiap kali dijalankan.
 */
class OrderSeeder extends Seeder
{
    /** Urutan alur normal pengerjaan. */
    private const FLOW = [
        Order::STATUS_PENDING,
        Order::STATUS_ACCEPTED,
        Order::STATUS_WASHING,
        Order::STATUS_IRONING,
        Order::STATUS_READY,
        Order::STATUS_DONE,
    ];

    public function run(): void
    {
        if (! app()->environment(['local', 'testing']) || ! config('development_accounts.seed_orders')) {
            $this->command?->info('Sample order seeding is disabled.');

            return;
        }

        mt_srand(2026);

        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $customers = User::customers()->get();
        $services = Service::active()->get();

        if ($customers->isEmpty() || $services->isEmpty()) {
            return;
        }

        $descriptions = [
            Order::STATUS_PENDING => 'Pesanan dibuat dan menunggu konfirmasi admin.',
            Order::STATUS_ACCEPTED => 'Cucian diterima di outlet.',
            Order::STATUS_WASHING => 'Cucian sedang dalam proses pencucian.',
            Order::STATUS_IRONING => 'Cucian sedang disetrika.',
            Order::STATUS_READY => 'Cucian sudah siap diambil.',
            Order::STATUS_DONE => 'Cucian telah diambil pelanggan.',
            Order::STATUS_CANCELLED => 'Pesanan dibatalkan.',
        ];

        // Urutkan dari yang terlama agar nomor invoice per hari berurutan.
        $daysAgo = [];
        for ($i = 0; $i < 40; $i++) {
            $daysAgo[] = mt_rand(0, 150);
        }
        rsort($daysAgo);

        foreach ($daysAgo as $d) {
            DB::transaction(function () use ($d, $customers, $services, $admin, $descriptions) {
                $createdAt = Carbon::now()->subDays($d)->setTime(mt_rand(8, 17), mt_rand(0, 59));
                $customer = $customers->random();

                // 1-3 layanan berbeda per order
                $picked = $services->shuffle()->take(mt_rand(1, 3));

                $total = 0;
                $maxDays = 1;
                $lines = [];
                foreach ($picked as $service) {
                    $qty = $service->unit === 'kg'
                        ? mt_rand(15, 80) / 10   // 1.5 - 8.0 kg
                        : mt_rand(1, 3);         // 1 - 3 item
                    $subtotal = round($qty * (float) $service->price, 2);
                    $total += $subtotal;
                    $maxDays = max($maxDays, $service->estimated_days);
                    $lines[] = [$service, $qty, $subtotal];
                }

                // Tentukan status akhir
                if ($d > 7) {
                    $final = mt_rand(1, 100) <= 90 ? Order::STATUS_DONE : Order::STATUS_CANCELLED;
                } else {
                    $final = array_merge(self::FLOW, [Order::STATUS_CANCELLED])[mt_rand(0, 6)];
                }

                // Tentukan status pembayaran
                if ($final === Order::STATUS_CANCELLED) {
                    $payStatus = Order::PAY_UNPAID;
                } elseif ($final === Order::STATUS_DONE) {
                    $payStatus = Order::PAY_PAID;
                } else {
                    $payStatus = [Order::PAY_UNPAID, Order::PAY_WAITING, Order::PAY_PAID][mt_rand(0, 2)];
                }

                $order = Order::create([
                    'invoice_number' => Order::generateInvoiceNumber($createdAt),
                    'user_id' => $customer->id,
                    'order_date' => $createdAt->toDateString(),
                    'estimated_completion' => $createdAt->copy()->addDays($maxDays)->toDateString(),
                    'total_price' => $total,
                    'payment_status' => $payStatus,
                    'order_status' => $final,
                    'notes' => mt_rand(0, 3) === 0 ? 'Mohon dipisahkan antara pakaian putih dan berwarna.' : null,
                ]);
                // created_at / updated_at disesuaikan dengan tanggal order
                $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

                foreach ($lines as [$service, $qty, $subtotal]) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'service_id' => $service->id,
                        'quantity' => $qty,
                        'unit_price' => $service->price,
                        'subtotal' => $subtotal,
                    ]);
                }

                // Riwayat status
                if ($final === Order::STATUS_CANCELLED) {
                    $sequence = [Order::STATUS_PENDING, Order::STATUS_CANCELLED];
                } else {
                    $sequence = array_slice(self::FLOW, 0, array_search($final, self::FLOW, true) + 1);
                }
                foreach ($sequence as $n => $status) {
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'changed_by' => $n === 0 ? null : $admin?->id,
                        'status' => $status,
                        'description' => $descriptions[$status],
                        'created_at' => $createdAt->copy()->addHours($n * 8),
                    ]);
                }

                // Pembayaran
                if ($payStatus !== Order::PAY_UNPAID) {
                    $method = mt_rand(0, 1) ? Payment::METHOD_CASH : Payment::METHOD_TRANSFER;
                    // Tunai selalu langsung lunas; transfer bisa menunggu konfirmasi.
                    $paymentStatus = ($payStatus === Order::PAY_PAID) ? Payment::STATUS_PAID : Payment::STATUS_WAITING;
                    if ($payStatus === Order::PAY_WAITING) {
                        $method = Payment::METHOD_TRANSFER;
                    }

                    Payment::create([
                        'order_id' => $order->id,
                        'payment_method' => $method,
                        'amount' => $total,
                        'payment_date' => $createdAt->copy()->addDays(min($maxDays, 1)),
                        'payment_status' => $paymentStatus,
                        'proof_of_payment' => null,
                    ]);
                }
            });
        }
    }
}
