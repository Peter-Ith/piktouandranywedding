<?php

namespace App\Exports;

use App\Models\Guest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class GuestsExport implements FromCollection, WithHeadings, WithEvents
{
    protected $totals = [];

    public function collection()
    {
        $guests = Guest::select('guest_id', 'name', 'payment_method', 'currency', 'amount')->get();

        // Calculate totals per currency
        $this->totals = $guests->groupBy('currency')->map(function ($group) {
            return $group->sum('amount');
        })->toArray();

        return $guests;
    }

    public function headings(): array
    {
        return [
            'Guest ID',
            'Name',
            'Payment Method',
            'Currency',
            'Amount',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $rowCount = $sheet->getHighestRow();
                $startRow = $rowCount + 2; // Leave one empty row after data

                // Write title for totals
                $sheet->setCellValue("A{$startRow}", "Totals by Currency:");

                $currentRow = $startRow + 1;

                foreach ($this->totals as $currency => $totalAmount) {
                    $sheet->setCellValue("D{$currentRow}", strtoupper($currency));
                    $sheet->setCellValue("E{$currentRow}", number_format($totalAmount, 2));
                    $currentRow++;
                }

                // Style totals header
                $sheet->getStyle("A{$startRow}:E{$currentRow}")
                    ->getFont()->setBold(true);

                // Optional: set number format for the amounts column
                $sheet->getStyle("E" . ($startRow + 1) . ":E{$currentRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');
            }
        ];
    }
}
