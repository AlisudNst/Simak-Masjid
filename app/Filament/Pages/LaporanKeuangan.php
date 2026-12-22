<?php

namespace App\Filament\Pages;

use App\Models\PemasukanBarang;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Actions\Action;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Filament\Notifications\Notification;
use App\Models\User;

class LaporanKeuangan extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static string $view = 'filament.pages.laporan-keuangan';
    protected static ?string $navigationLabel = 'Laporan Keuangan';
    protected static ?string $title = 'Laporan Keuangan';
    protected static ?string $slug = 'laporan-keuangan';

    public $start_date;
    public $end_date;
    public $total_pemasukan = 0;
    public $total_pengeluaran = 0;
    public $saldo = 0;
    public $dataPemasukan = [];
    public $dataPemasukanBarang = [];
    public $dataPengeluaran = [];

    protected function getFormSchema(): array 
    {
        return [
            Section::make('Filter Laporan')
                ->schema([
                    DatePicker::make('start_date')
                        ->label('Dari Tanggal')
                        ->required()
                        ->native(false),
                        
                    DatePicker::make('end_date')
                        ->label('Sampai Tanggal')
                        ->required()
                        ->native(false),
                ])
                ->columns(2),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('generate')
                ->label('Generate Laporan')
                ->submit('generateReport')
                ->color('primary'),
        ];
    }

    public function generateReport()
    {
        $this->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {
            // Hitung total
            $this->total_pemasukan = Pemasukan::where('status', 'approved_pengurus')
                ->whereBetween('tanggal', [$this->start_date, $this->end_date])
                ->sum('nominal');

            $this->total_pengeluaran = Pengeluaran::where('status', 'approved_pengurus')
                ->whereBetween('tanggal', [$this->start_date, $this->end_date])
                ->sum('jumlah');

            $this->saldo = $this->total_pemasukan - $this->total_pengeluaran;
            
            // Ambil data untuk tabel
            $this->dataPemasukan = Pemasukan::with('sumberDana')
                ->where('status', 'approved_pengurus')
                ->whereBetween('tanggal', [$this->start_date, $this->end_date])
                ->orderBy('tanggal', 'desc')
                ->get();

            $this->dataPemasukanBarang = PemasukanBarang::with([
                'sumberdana',
                'inventory' => function($query) {
                    $query->select('id', 'nama_barang', 'jumlah');
                }
            ])->whereBetween('tanggal', [$this->start_date, $this->end_date])
                ->orderBy('tanggal', 'desc')
                ->get();
                
            $this->dataPengeluaran = Pengeluaran::with('kategoriPengeluaran')
                ->where('status', 'approved_pengurus')
                ->whereBetween('tanggal', [$this->start_date, $this->end_date])
                ->orderBy('tanggal', 'desc')
                ->get();

            Notification::make()
                ->title('Laporan Berhasil Digenerate')
                ->success()
                ->send();
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }
    public function getGenerateReportActionProperty()
    {
        return $this->getGenerateReportAction();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole([
            User::ROLE_SUPER_ADMIN,
            User::ROLE_ADMIN_MASJID,
            User::ROLE_BENDAHARA,
            User::ROLE_PENGURUS,
        ]) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }
}