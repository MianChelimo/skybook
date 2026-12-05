<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;


#[Signature('app:expire-pending-payments')]
#[Description('Command description')]
class ExpirePendingPayments extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredPayments= Payment::where('status', 'pending')
        ->where('expires_at', '<=', now())->get();
        
        $expiredCount=0;
         foreach ($expiredPayments as $payment) {

        if ($expiryService->expirePayment($payment->id)) {
            $expiredCount++;
        }
    }

    $this->info("Expired {$expiredCount} payments successfully.");

    }
}
