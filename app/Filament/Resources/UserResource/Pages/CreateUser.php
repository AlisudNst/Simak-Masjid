<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Services\TenantContext;

use Filament\Resources\Pages\CreateRecord;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        Gate::authorize('create', User::class);

        $role = $data['role'] ?? null;

        // Validasi ulang di server, bukan hanya pilihan form.
        if (!array_key_exists(
            $role,
            UserResource::availableRoleOptions()
        )) {
            throw ValidationException::withMessages([
                'role' => 'Role yang dipilih tidak diizinkan.',
            ]);
        }

        $tenantId = app(TenantContext::class)->requireId();

        $user = new User();

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $role,
            'tenant_id' => $tenantId,
        ]);

        $user->save();

        return $user;
    }
}
