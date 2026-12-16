<?php

use App\Models\Dukuh;
use App\Models\Wilayah;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Wilayah::all()
            ->groupBy('dusun')
            ->values()
            ->each(function ($items, $i) {
                $dusun = $items->first()->dusun;
                $rws = $items->pluck('rw')
                    ->unique()
                    ->sort()
                    ->map(fn ($r) => 'RW ' . $r)
                    ->implode(', ');
                $rts = 'RT ' . $items->pluck('rt')->min()
                    . ' - RT ' . $items->pluck('rt')->max()
                    . ' (' . $items->count() . ' RT)';

                Dukuh::firstOrCreate(
                    ['nama_dukuh' => $dusun],
                    [
                        'cakupan_rw' => $rws,
                        'cakupan_rt' => $rts,
                        'urutan' => $i + 1,
                    ]
                );
            });
    }

    public function down(): void
    {
        // Tidak menghapus data dukuh yang sudah diedit admin
    }
};