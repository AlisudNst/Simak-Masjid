<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;

use Filament\Resources\Pages\EditRecord;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        Gate::authorize('update', $record);

        $role = $data['role'] ?? null;

        if (!array_key_exists(
            $role,
            UserResource::availableRoleOptions()
        )) {
            throw ValidationException::withMessages([
                'role' => 'Role yang dipilih tidak diizinkan.',
            ]);
        }

        $record->name = $data['name'];
        $record->email = $data['email'];
        $record->role = $role;

        // Password hanya diubah jika pengguna mengisi field.
        if (filled($data['password'] ?? null)) {
            $record->password = $data['password'];
        }

        // tenant_id tidak pernah diubah melalui form.
        $record->save();

        return $record;
    }
}
