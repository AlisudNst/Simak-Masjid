<?php

namespace App\Services;

use App\Models\MasjidRegistration;
use App\Models\MasjidRegistrationAccount;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use DomainException;
use Throwable;

class MasjidRegistrationApprovalService
{
    /**
     * Memastikan hanya Super Admin yang memproses registrasi.
     */
    private function ensureSuperAdmin(User $reviewer): void
    {
        if (!$reviewer->hasRole(User::ROLE_SUPER_ADMIN)) {
            throw new DomainException(
                'Hanya Super Admin yang dapat memproses registrasi masjid.'
            );
        }
    }

    /**
     * Menyetujui registrasi dan membuat tenant beserta tiga akun.
     */
    public function approve(
        int $registrationId,
        User $reviewer
    ): Tenant {
        $this->ensureSuperAdmin($reviewer);

        $publicLogoPath = null;

        try {
            return DB::transaction(function () use (
                $registrationId,
                $reviewer,
                &$publicLogoPath
            ) {
                $registration = MasjidRegistration::query()
                    ->lockForUpdate()
                    ->findOrFail($registrationId);

                if ($registration->status !== 'pending') {
                    throw new DomainException(
                        'Registrasi ini sudah pernah diproses.'
                    );
                }

                /*
                 * Role yang wajib tersedia.
                 */
                $requiredRoles = [
                    User::ROLE_ADMIN_MASJID,
                    User::ROLE_BENDAHARA,
                    User::ROLE_PENGURUS,
                ];

                $accounts = $registration->accounts()
                    ->lockForUpdate()
                    ->get();

                if ($accounts->count() !== 3) {
                    throw new DomainException(
                        'Registrasi harus memiliki tepat tiga akun awal.'
                    );
                }

                /*
                 * Pastikan setiap role tersedia dan tidak ada
                 * role tambahan yang tidak diizinkan.
                 */
                foreach ($requiredRoles as $role) {
                    $account = $accounts->firstWhere('role', $role);

                    if (!$account || !$account->password_hash) {
                        throw new DomainException(
                            'Data akun ' . $role . ' tidak lengkap.'
                        );
                    }
                }

                foreach ($accounts as $account) {
                    if (!in_array($account->role, $requiredRoles, true)) {
                        throw new DomainException(
                            'Terdapat role akun yang tidak diizinkan.'
                        );
                    }
                }

                /*
                 * Pastikan email ketiga akun berbeda.
                 */
                $emails = $accounts
                    ->pluck('email')
                    ->map(fn ($email) => strtolower(trim($email)));

                if ($emails->unique()->count() !== 3) {
                    throw new DomainException(
                        'Email ketiga akun harus berbeda.'
                    );
                }

                /*
                 * Periksa kembali email pada saat persetujuan.
                 * Ini mencegah konflik jika email dipakai setelah
                 * permohonan pertama kali dikirim.
                 */
                $emailAlreadyUsed = User::query()
                    ->whereIn('email', $emails->all())
                    ->exists();

                if ($emailAlreadyUsed) {
                    throw new DomainException(
                        'Salah satu email calon pengguna sudah digunakan oleh akun SIMAK-Masjid.'
                    );
                }

                $emailInOtherPending = MasjidRegistrationAccount::query()
                    ->whereIn('email', $emails->all())
                    ->where('masjid_registration_id', '!=', $registration->id)
                    ->whereHas('registration', function ($query) {
                        $query->where('status', 'pending');
                    })
                    ->exists();

                if ($emailInOtherPending) {
                    throw new DomainException(
                        'Salah satu email sedang digunakan pada permohonan masjid lain.'
                    );
                }

                /*
                 * Buat slug unik berdasarkan nama dan ID registrasi.
                 */
                $baseSlug = Str::slug($registration->name);

                if ($baseSlug === '') {
                    $baseSlug = 'masjid';
                }

                $slug = $baseSlug . '-' . $registration->id;
                $counter = 1;

                while (Tenant::query()->where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' .
                        $registration->id . '-' . $counter;

                    $counter++;
                }

                /*
                 * Buat tenant baru.
                 */
                $tenant = Tenant::create([
                    'name' => $registration->name,
                    'slug' => $slug,
                    'alamat' => $registration->alamat,
                    'kontak' => $registration->kontak,
                    'logo_path' => null,
                    'is_active' => true,
                ]);

                /*
                 * Jika ada logo, salin dari penyimpanan privat
                 * ke penyimpanan publik setelah masjid disetujui.
                 */
                if (
                    $registration->logo_path &&
                    Storage::disk('local')->exists($registration->logo_path)
                ) {
                    $extension = pathinfo(
                        $registration->logo_path,
                        PATHINFO_EXTENSION
                    );

                    $extension = strtolower($extension);

                    if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                        throw new DomainException(
                            'Format logo registrasi tidak valid.'
                        );
                    }

                    $publicLogoPath = 'tenants/' .
                        $tenant->id .
                        '/logo/logo.' .
                        $extension;

                    $contents = Storage::disk('local')->get(
                        $registration->logo_path
                    );

                    if (!Storage::disk('public')->put(
                        $publicLogoPath,
                        $contents
                    )) {
                        throw new DomainException(
                            'Logo masjid gagal dipindahkan ke penyimpanan publik.'
                        );
                    }

                    $tenant->update([
                        'logo_path' => $publicLogoPath,
                    ]);
                }

                /*
                 * Buat tiga akun pengguna.
                 */
                foreach ($requiredRoles as $role) {
                    $account = $accounts->firstWhere('role', $role);

                    $user = new User();

                    $user->forceFill([
                        'name' => $account->name,
                        'email' => strtolower(trim($account->email)),

                        // Password sudah di-hash saat registrasi.
                        // Model User menggunakan hashed cast.
                        'password' => $account->password_hash,

                        'tenant_id' => $tenant->id,
                        'role' => $role,
                    ]);

                    $user->save();

                    /*
                     * Hapus hash dari tabel permohonan setelah
                     * akun berhasil dibuat.
                     */
                    $account->update([
                        'password_hash' => null,
                    ]);
                }

                /*
                 * Tandai permohonan sebagai disetujui.
                 */
                $registration->update([
                    'status' => 'approved',
                    'tenant_id' => $tenant->id,
                    'reviewed_by' => $reviewer->id,
                    'reviewed_at' => now(),
                    'alasan_penolakan' => null,
                ]);

                /*
                 * Catat aktivitas persetujuan pada audit log tenant.
                 */
                DB::table('audit_logs')->insert([
                    'tenant_id' => $tenant->id,
                    'user_id' => $reviewer->id,
                    'entitas' => 'MasjidRegistration',
                    'aksi' => 'approved',
                    'deskripsi' =>
                        'Registrasi masjid ' . $tenant->name .
                        ' telah disetujui oleh Super Admin.',
                    'created_at' => now(),
                ]);

                return $tenant;
            });
        } catch (Throwable $exception) {
            /*
             * Jika transaksi database gagal, hapus logo publik
             * yang mungkin sudah telanjur disalin.
             */
            if ($publicLogoPath) {
                Storage::disk('public')->delete($publicLogoPath);
            }

            throw $exception;
        }
    }

    /**
     * Menolak permohonan registrasi.
     */
    public function reject(
        int $registrationId,
        User $reviewer,
        string $reason
    ): void {
        $this->ensureSuperAdmin($reviewer);

        $reason = trim($reason);

        if (mb_strlen($reason) < 10) {
            throw new DomainException(
                'Alasan penolakan minimal 10 karakter.'
            );
        }

        DB::transaction(function () use (
            $registrationId,
            $reviewer,
            $reason
        ) {
            $registration = MasjidRegistration::query()
                ->lockForUpdate()
                ->findOrFail($registrationId);

            if ($registration->status !== 'pending') {
                throw new DomainException(
                    'Registrasi ini sudah pernah diproses.'
                );
            }

            $registration->update([
                'status' => 'rejected',
                'alasan_penolakan' => $reason,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            /*
             * Password tidak diperlukan lagi setelah ditolak.
             * Email dan nama akun tetap disimpan sebagai arsip.
             */
            $registration->accounts()->update([
                'password_hash' => null,
            ]);
        });
    }
}