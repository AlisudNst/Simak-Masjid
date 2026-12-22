<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\PemasukanBarang;
use App\Observers\PemasukanBarangObserver;
use App\Models\User;
use App\Observers\UserObserver;
use App\Services\TenantContext;

use App\Observers\TransactionAuditObserver;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Tenant;
use App\Models\SumberDana;
use App\Models\Inventory;
use App\Models\KategoriPengeluaran;
use App\Models\LaporanKeuangan;

use App\Policies\FinancialTransactionPolicy;
use App\Policies\UserPolicy;
use App\Policies\MasterDataPolicy;
use App\Policies\TenantPolicy;
use App\Models\KegiatanMasjid;

use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(
            TenantContext::class,
            fn () => new TenantContext()
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Approval dan transaksi keuangan.
        Gate::policy(
            Pemasukan::class,
            FinancialTransactionPolicy::class
        );

        Gate::policy(
            Pengeluaran::class,
            FinancialTransactionPolicy::class
        );

        // Pengelolaan pengguna.
        Gate::policy(
            User::class,
            UserPolicy::class
        );

        // Pengelolaan tenant.
        Gate::policy(
            Tenant::class,
            TenantPolicy::class
        );

        // Data master.
        Gate::policy(
            SumberDana::class,
            MasterDataPolicy::class
        );

        Gate::policy(
            Inventory::class,
            MasterDataPolicy::class
        );

        Gate::policy(
            KategoriPengeluaran::class,
            MasterDataPolicy::class
        );

        Gate::policy(
            PemasukanBarang::class,
            MasterDataPolicy::class
        );

        Gate::policy(
            LaporanKeuangan::class,
            MasterDataPolicy::class
        );

        Pemasukan::observe(TransactionAuditObserver::class);

        Pengeluaran::observe(TransactionAuditObserver::class);

        Gate::policy(
            KegiatanMasjid::class,
            MasterDataPolicy::class
        );
    }
}
