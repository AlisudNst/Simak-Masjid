<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Masjid;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $masjid = Masjid::create([
            'user_id' => $user->id,
            'nama_masjid' => 'Masjid ' . $user->name,
            'alamat' => 'Alamat belum diisi',
            'kontak' => 'Kontak belum diisi'
        ]);
        
        // Update relasi balik di user
        $user->masjid_id = $masjid->id;
        $user->save();
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
