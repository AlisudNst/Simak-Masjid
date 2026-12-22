<?php

namespace App\Http\Controllers;

use App\Models\MasjidRegistrationDocument;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class MasjidRegistrationDocumentController extends Controller
{
    public function download(
        MasjidRegistrationDocument $document
    ) {
        $user = auth()->user();

        abort_unless(
            $user && $user->hasRole(User::ROLE_SUPER_ADMIN),
            403
        );

        $path = $document->file_path;

        $expectedPrefix = 'masjid-registrations/' .
            $document->masjid_registration_id .
            '/documents/';

        abort_unless(
            str_starts_with($path, $expectedPrefix)
                && !str_contains($path, '..')
                && !str_contains($path, '\\'),
            404
        );

        $disk = Storage::disk('local');

        abort_unless($disk->exists($path), 404);

        $mimeType = $disk->mimeType($path);

        abort_unless(
            in_array($mimeType, [
                'application/pdf',
                'image/jpeg',
                'image/png',
            ], true),
            404
        );

        $extension = match ($mimeType) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        };

        return response()->download(
            $disk->path($path),
            'bukti-registrasi-' .
                $document->id . '.' . $extension,
            [
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}