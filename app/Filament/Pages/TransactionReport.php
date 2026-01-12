<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Tables;
use App\Models\Payment;
use Filament\Pages\Page;
use Filament\Tables\Table;
use App\Exports\PaymentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Concerns\InteractsWithTable;
use UnitEnum;


class TransactionReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Laporan Transaksi';
    // protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected string $view = 'filament.pages.transaction-report';
    protected static string | UnitEnum | null $navigationGroup = 'MENU PEMBUKUAN';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    
    // Hapus properti yang tidak perlu
    // protected static ?string $navigationIcon = Heroicon::ChartBar;

    /* ================= HEADER ACTIONS (Export PDF & Excel) ================ */
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('export_excel')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => $this->exportExcel()),
            
            \Filament\Actions\Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->action(fn () => $this->exportPdf()),
        ];
    }

    public function exportExcel()
    {
        return Excel::download(
            new PaymentsExport(),
            'laporan-transaksi.xlsx'
        );
    }

    public function exportPdf()
    {
        $payments = Payment::with(['booking.court'])
            ->where('payment_status', 'lunas')
            ->get();

        $pdf = Pdf::loadView('reports.transactions-pdf', compact('payments'));
        return response()->streamDownload(
            fn () => print($pdf->output()),
            'laporan-transaksi.pdf'
        );
    }
    

    /* ================= TABLE (Isi Laporan) ================ */
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Payment::with(['booking.court'])
                    ->where('payment_status', 'lunas')
            )
            ->columns([
                TextColumn::make('booking.booking_code')
                    ->label('Kode Booking')
                    ->searchable(),

                TextColumn::make('booking.customer_name')
                    ->label('Nama Penyewa')
                    ->searchable(),

                TextColumn::make('booking.court.court_name')
                    ->label('Lapangan'),

                TextColumn::make('amount')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->formatStateUsing(fn ($state) => strtoupper($state)),

                TextColumn::make('paid_at')
                    ->label('Tanggal Bayar')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('paid_at', 'desc')
            ->filters([
                Filter::make('paid_between')
                    ->form([
                        DatePicker::make('paid_from')->label('Dari'),
                        DatePicker::make('paid_until')->label('Sampai'),
                    ])
                    ->query(function ($query, $data) {
                        return $query
                            ->when($data['paid_from'], fn ($q) => $q->whereDate('paid_at', '>=', $data['paid_from']))
                            ->when($data['paid_until'], fn ($q) => $q->whereDate('paid_at', '<=', $data['paid_until']));
                    }),
            ]);
    }
    
    // Tambahkan method untuk menghitung total pendapatan jika diperlukan
    public function getTotalRevenue()
    {
        return Payment::where('payment_status', 'lunas')->sum('amount');
    }
}