<?php

namespace App\Console\Commands;

use App\Services\SchemeService;
use Illuminate\Console\Command;

class ProcessBank extends Command
{
    protected $signature = 'bank:process';

    protected $description = 'Pay FDR profits and collect due DPS and loan installments';

    public function handle(): int
    {
        $r = SchemeService::runAll();
        $this->info("FDR profits paid: {$r['fdr_profits']}, DPS installments: {$r['dps_installments']}, loan installments: {$r['loan_installments']}");

        return self::SUCCESS;
    }
}
