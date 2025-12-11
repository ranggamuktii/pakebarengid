<?php

namespace App\Console\Commands;

use App\Services\MayarService;
use Illuminate\Console\Command;

class MayarSyncTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mayar:sync
                          {--balance : Tampilkan saldo Mayar}
                          {--unpaid : Tampilkan transaksi unpaid}
                          {--paid : Tampilkan transaksi paid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi transaksi Mayar dengan database';

    /**
     * Execute the console command.
     */
    public function handle(MayarService $mayar): int
    {
        $this->info('=== MAYAR TRANSACTION SYNC ===');
        $this->newLine();

        try {
            // Tampilkan balance jika diminta
            if ($this->option('balance')) {
                $this->info('Mengecek saldo Mayar...');
                $balance = $mayar->getBalance();

                $this->table(
                    ['Field', 'Value'],
                    [
                        ['Total Balance', 'Rp ' . number_format($balance['totalBalance'] ?? 0, 0, ',', '.')],
                        ['Available Balance', 'Rp ' . number_format($balance['availableBalance'] ?? 0, 0, ',', '.')],
                        ['Pending Balance', 'Rp ' . number_format($balance['pendingBalance'] ?? 0, 0, ',', '.')],
                    ]
                );
                $this->newLine();
            }

            // Tampilkan unpaid transactions jika diminta
            if ($this->option('unpaid')) {
                $this->info('Mengecek transaksi unpaid...');
                $unpaid = $mayar->getUnpaidTransactions(1, 20);

                if (empty($unpaid)) {
                    $this->warn('Tidak ada transaksi unpaid');
                } else {
                    $rows = [];
                    foreach ($unpaid as $tx) {
                        $rows[] = [
                            $tx['id'] ?? '-',
                            $tx['referenceId'] ?? '-',
                            'Rp ' . number_format($tx['amount'] ?? 0, 0, ',', '.'),
                            $tx['status'] ?? '-',
                            $tx['createdAt'] ?? '-',
                        ];
                    }

                    $this->table(
                        ['ID', 'Reference ID', 'Amount', 'Status', 'Created At'],
                        $rows
                    );

                    $this->info('Total: ' . count($unpaid) . ' transaksi unpaid');
                }
                $this->newLine();
            }

            // Tampilkan paid transactions jika diminta
            if ($this->option('paid')) {
                $this->info('Mengecek transaksi paid...');
                $paid = $mayar->getPaidTransactions(1, 20);

                if (empty($paid)) {
                    $this->warn('Tidak ada transaksi paid');
                } else {
                    $rows = [];
                    foreach ($paid as $tx) {
                        $rows[] = [
                            $tx['id'] ?? '-',
                            $tx['referenceId'] ?? '-',
                            'Rp ' . number_format($tx['amount'] ?? 0, 0, ',', '.'),
                            $tx['status'] ?? '-',
                            $tx['paidAt'] ?? $tx['createdAt'] ?? '-',
                        ];
                    }

                    $this->table(
                        ['ID', 'Reference ID', 'Amount', 'Status', 'Paid At'],
                        $rows
                    );

                    $this->info('Total: ' . count($paid) . ' transaksi paid');
                }
                $this->newLine();
            }

            // Jika tidak ada option, lakukan full sync atau tampilkan recent transactions
            if (!$this->option('balance') && !$this->option('unpaid') && !$this->option('paid')) {
                $this->info('Mengecek transaksi terbaru dari Mayar...');

                $transactions = $mayar->getTransactions(1, 20);

                if (empty($transactions)) {
                    $this->warn('Tidak ada transaksi ditemukan');
                } else {
                    $rows = [];
                    $settled = 0;
                    $pending = 0;

                    foreach ($transactions as $tx) {
                        $status = $tx['status'] ?? '-';
                        if ($status === 'settled') $settled++;
                        else $pending++;

                        $rows[] = [
                            substr($tx['id'] ?? '-', 0, 8) . '...',
                            $tx['customer']['name'] ?? '-',
                            'Rp ' . number_format($tx['credit'] ?? 0, 0, ',', '.'),
                            $status,
                            $tx['paymentMethod'] ?? '-',
                            date('Y-m-d H:i', ($tx['createdAt'] ?? 0) / 1000),
                        ];
                    }

                    $this->table(
                        ['TX ID', 'Customer', 'Amount', 'Status', 'Method', 'Time'],
                        $rows
                    );

                    $this->info("Total: " . count($transactions) . " transaksi (Settled: {$settled}, Pending: {$pending})");
                }
                $this->newLine();
            }

            $this->newLine();
            $this->info('✓ Selesai!');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
