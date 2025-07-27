<?php

namespace App\Observers;

use App\Models\PemasukanBarang;

class PemasukanBarangObserver
{
    /**
     * Handle the PemasukanBarang "created" event.
     */
    public function created(PemasukanBarang $pemasukanBarang): void
    {
        $inventory = $pemasukanBarang->inventory;
        $inventory->jumlah += $pemasukanBarang->jumlah_barang;
        $inventory->save();
    }

    /**
     * Handle the PemasukanBarang "updated" event.
     */
    public function updated(PemasukanBarang $pemasukanBarang): void
    {
        if ($pemasukanBarang->isDirty('jumlah_barang')) {
            $inventory = $pemasukanBarang->inventory;
            $diff = $pemasukanBarang->jumlah_barang - $pemasukanBarang->getOriginal('jumlah_barang');
            $inventory->jumlah += $diff;
            $inventory->save();
        }
    }

    /**
     * Handle the PemasukanBarang "deleted" event.
     */
    public function deleted(PemasukanBarang $pemasukanBarang): void
    {
        $inventory = $pemasukanBarang->inventory;
        $inventory->jumlah -= $pemasukanBarang->jumlah_barang;
        $inventory->save();
    }

    /**
     * Handle the PemasukanBarang "restored" event.
     */
    public function restored(PemasukanBarang $pemasukanBarang): void
    {
        //
    }

    /**
     * Handle the PemasukanBarang "force deleted" event.
     */
    public function forceDeleted(PemasukanBarang $pemasukanBarang): void
    {
        //
    }
}
