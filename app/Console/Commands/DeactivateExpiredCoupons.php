<?php

namespace App\Console\Commands;

use App\Models\Coupon;
use Illuminate\Console\Command;

class DeactivateExpiredCoupons extends Command
{
    protected $signature = 'coupons:deactivate-expired';
    protected $description = 'Automatically deactivate coupons that have passed their end date';

    public function handle(): int
    {
        $count = Coupon::where('is_active', true)
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->update(['is_active' => false]);

        if ($count > 0) {
            $this->info("Deactivated {$count} expired coupon(s).");
        } else {
            $this->info('No expired coupons to deactivate.');
        }

        return Command::SUCCESS;
    }
}
