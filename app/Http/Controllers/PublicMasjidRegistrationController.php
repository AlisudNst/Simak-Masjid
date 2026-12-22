<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MasjidRegistration;
use App\Models\MasjidRegistrationAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;
use Illuminate\Support\Facades\Validator;

class PublicMasjidRegistrationController extends Controller
{
    /**
     * Menampilkan formulir registrasi masjid.
     */
    public function create()
    {
        return view('public.masjid.registrasi');
    }

    /**
     * Menyimpan permohonan registrasi masjid.
     */
    public function store(Request $request)
    {
        $safeInput = $request->except([
            'accounts',
            'logo',
            'surat_keterangan',
            'foto_masjid',
            'sk_pengurus',
            'dokumen_pendukung',
        ]);

        $validator = Validator::make(
            $request->all(),
            [
                // Identitas masjid.
            'name' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:3000'],
            'kontak' => ['required', 'string', 'max:50'],

            // Logo tidak wajib.
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            // Penanggung jawab.
            'nama_penanggung_jawab' => [
                'required',
                'string',
                'max:255',
            ],

            'kontak_penanggung_jawab' => [
                'required',
                'string',
                'max:50',
            ],

            // Tiga akun awal.
            'accounts' => [
                'required',
                'array:admin,bendahara,pengurus',
            ],

            'accounts.admin.name' => [
                'required',
                'string',
                'max:255',
            ],

            'accounts.admin.email' => [
                'required',
                'email',
                'max:255',
            ],

            'accounts.admin.password' => [
                'required',
                'string',
                'min:10',
                'confirmed',
            ],

            'accounts.admin.password_confirmation' => [
                'required',
                'string',
            ],

            'accounts.bendahara.name' => [
                'required',
                'string',
                'max:255',
            ],

            'accounts.bendahara.email' => [
                'required',
                'email',
                'max:255',
            ],

            'accounts.bendahara.password' => [
                'required',
                'string',
                'min:10',
                'confirmed',
            ],

            'accounts.bendahara.password_confirmation' => [
                'required',
                'string',
            ],

            'accounts.pengurus.name' => [
                'required',
                'string',
                'max:255',
            ],

            'accounts.pengurus.email' => [
                'required',
                'email',
                'max:255',
            ],

            'accounts.pengurus.password' => [
                'required',
                'string',
                'min:10',
                'confirmed',
            ],

            'accounts.pengurus.password_confirmation' => [
                'required',
                'string',
            ],

            // Bukti keberadaan masjid.
            'surat_keterangan' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'foto_masjid' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'sk_pengurus' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'dokumen_pendukung' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'persetujuan_data' => [
                'required',
                'accepted',
            ],
            ],
            [
                'surat_keterangan.required' =>
                    'Surat keterangan keberadaan masjid wajib diunggah.',
                'foto_masjid.required' =>
                    'Foto bangunan masjid wajib diunggah.',
                'accounts.*.password.min' =>
                    'Password setiap akun minimal 10 karakter.',
                'accounts.*.password.confirmed' =>
                    'Konfirmasi password tidak sesuai.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($safeInput);
        }

        $validated = $validator->validated();

        /*
         * Email ketiga akun harus berbeda.
         */
        $emails = [
            strtolower(trim($validated['accounts']['admin']['email'])),
            strtolower(trim($validated['accounts']['bendahara']['email'])),
            strtolower(trim($validated['accounts']['pengurus']['email'])),
        ];

        if (count(array_unique($emails)) !== 3) {
            return back()
                ->withErrors([
                    'accounts' =>
                        'Email Admin, Bendahara, dan Pengurus harus berbeda.',
                ])
                ->withInput($safeInput);
        }

        /*
         * Jangan menggunakan email yang sudah terdaftar
         * pada tabel users.
         */
        $emailAlreadyUsed = User::query()
            ->whereIn('email', $emails)
            ->exists();

        /*
         * Jangan menggunakan email yang masih berada
         * dalam permohonan registrasi pending.
         */
        $emailInPendingRegistration = MasjidRegistrationAccount::query()
            ->whereIn('email', $emails)
            ->whereHas('registration', function ($query) {
                $query->where('status', 'pending');
            })
            ->exists();

        if ($emailAlreadyUsed || $emailInPendingRegistration) {
            return back()
                ->withErrors([
                    'accounts' =>
                        'Salah satu email sudah digunakan oleh akun SIMAK-Masjid atau permohonan lain yang masih menunggu persetujuan.',
                ])
                ->withInput($safeInput);
        }

        /*
         * File yang berhasil disimpan akan dicatat agar
         * dapat dibersihkan jika transaksi database gagal.
         */
        $storedPaths = [];

        try {
            $registration = DB::transaction(function () use (
                $validated,
                $request,
                &$storedPaths
            ) {
                /*
                 * 1. Simpan identitas masjid.
                 */
                $registration = MasjidRegistration::create([
                    'name' => $validated['name'],
                    'alamat' => $validated['alamat'],
                    'kontak' => $validated['kontak'],
                    'nama_penanggung_jawab' =>
                        $validated['nama_penanggung_jawab'],
                    'kontak_penanggung_jawab' =>
                        $validated['kontak_penanggung_jawab'],
                    'status' => 'pending',
                ]);

                /*
                 * 2. Simpan logo jika diunggah.
                 * Logo masih privat selama proses verifikasi.
                 */
                if ($request->hasFile('logo')) {
                    $logoPath = $request->file('logo')->store(
                        'masjid-registrations/' .
                        $registration->id . '/logo',
                        'local'
                    );

                    if (!$logoPath) {
                        throw new \RuntimeException(
                            'Gagal menyimpan logo masjid.'
                        );
                    }

                    $storedPaths[] = $logoPath;

                    $registration->update([
                        'logo_path' => $logoPath,
                    ]);
                }

                /*
                 * 3. Simpan tiga akun calon pengguna.
                 * Role tidak berasal dari input bebas pengguna.
                 */
                $roles = [
                    'admin' => User::ROLE_ADMIN_MASJID,
                    'bendahara' => User::ROLE_BENDAHARA,
                    'pengurus' => User::ROLE_PENGURUS,
                ];

                foreach ($roles as $key => $role) {
                    $account = $validated['accounts'][$key];

                    $registration->accounts()->create([
                        'name' => $account['name'],
                        'email' => strtolower(trim($account['email'])),
                        'password_hash' => Hash::make(
                            $account['password']
                        ),
                        'role' => $role,
                    ]);
                }

                /*
                 * 4. Simpan dokumen bukti secara privat.
                 */
                $documentFields = [
                    'surat_keterangan' => 'surat_keterangan',
                    'foto_masjid' => 'foto_masjid',
                    'sk_pengurus' => 'sk_pengurus',
                    'dokumen_pendukung' => 'dokumen_pendukung',
                ];

                foreach ($documentFields as $field => $type) {
                    if (!$request->hasFile($field)) {
                        continue;
                    }

                    $file = $request->file($field);

                    $path = $file->store(
                        'masjid-registrations/' .
                        $registration->id .
                        '/documents/' .
                        $type,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan dokumen registrasi.'
                        );
                    }

                    $storedPaths[] = $path;

                    $registration->documents()->create([
                        'jenis_dokumen' => $type,
                        'file_path' => $path,
                        'nama_file_asli' => Str::limit(
                            $file->getClientOriginalName(),
                            240,
                            ''
                        ),
                        'mime_type' => $file->getMimeType(),
                        'ukuran_file' => $file->getSize(),
                    ]);
                }

                return $registration;
            });

        } catch (Throwable $exception) {

            // Hapus file yang sudah terlanjur tersimpan
            // apabila proses database gagal.
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            // Catat error ke Laravel log.
            report($exception);

            // Kembalikan pengguna ke formulir.
            // Password dan file tidak dimasukkan ke session.
            return back()
                ->withInput($safeInput)
                ->withErrors([
                    'registration' =>
                        'Registrasi belum berhasil disimpan. Silakan periksa kembali dan coba lagi.',
                ]);
        }

        $registrationCode = 'SIMAK-REG-' .
            now()->format('Ymd') . '-' .
            str_pad((string) $registration->id, 6, '0', STR_PAD_LEFT);

        return redirect()
            ->route('public.masjid.registrasi.selesai')
            ->with('registration_code', $registrationCode);
    }

    /**
     * Halaman informasi setelah registrasi berhasil.
     */
    public function success()
    {
        $registrationCode = session('registration_code');

        if (!$registrationCode) {
            return redirect()->route('public.masjid.registrasi');
        }

        return view('public.masjid.registrasi-berhasil', [
            'registrationCode' => $registrationCode,
        ]);
    }
}