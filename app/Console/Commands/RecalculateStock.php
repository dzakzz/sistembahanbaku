<?php

namespace App\Console\Commands;

use App\Models\BahanBaku;
use App\Models\PenerimaanBahan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalculateStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:recalculate-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate main stock for all raw materials based on batch sisa_stok';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting stock recalculation...');

        DB::transaction(function () {
            $bahanBakus = BahanBaku::all();

            foreach ($bahanBakus as $bahanBaku) {
                $calculatedStok = PenerimaanBahan::where('bahan_baku_id', $bahanBaku->id)
                    ->where('status_qc', 'Lulus')
                    ->sum('sisa_stok');

                if ($bahanBaku->stok != $calculatedStok) {
                    $this->line("Updating {$bahanBaku->nama}: {$bahanBaku->stok} -> {$calculatedStok}");
                    $bahanBaku->stok = $calculatedStok;
                    $bahanBaku->save();
                }
            }
        });

        $this->info('Stock recalculation completed!');
    }
}
