<?php

namespace App\Listeners;

use App\Events\BarangMasuk;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateStokBarang
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BarangMasuk $event): void
    {
        $pemasukan = $event->pemasukan;
        $inventory = $pemasukan->inventory;
        $inventory->increment('jumlah', $pemasukan->jumlah_barang);
    }
}
