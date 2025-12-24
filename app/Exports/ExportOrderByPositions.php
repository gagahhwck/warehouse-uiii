<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExportOrderByPositions implements FromView, WithEvents
{

    protected $filters;
    protected $data;
    protected $positionName;
    protected $filterBy;
    
    public function __construct($data, $filters, $positionName = null, $filterBy = null)
    {
        $this->data = $data;
        $this->filters = $filters;
        $this->positionName = $positionName;
        $this->filterBy = $filterBy;
    }

    public function view(): View
    {   
        return view('exports.order-by-positions', [
            'data' => $this->data,
            'filters' => $this->filters,
            'positionName' => $this->positionName,
            'filterBy' => $this->filterBy,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $highestRow = $sheet->getHighestRow();

                // Set column widths
                $sheet->getColumnDimension('A')->setWidth(18);  // Tanggal Checkout
                $sheet->getColumnDimension('B')->setWidth(25);  // No Invoice
                $sheet->getColumnDimension('C')->setWidth(20);  // Nama Pemesan
                $sheet->getColumnDimension('D')->setWidth(20);  // Nama Posisi
                $sheet->getColumnDimension('E')->setWidth(25);  // Nama Barang
                $sheet->getColumnDimension('F')->setWidth(12);  // Jumlah
                $sheet->getColumnDimension('G')->setWidth(15);  // Harga Satuan
                $sheet->getColumnDimension('H')->setWidth(15);  // Total Harga
                $sheet->getColumnDimension('I')->setWidth(12);  // Kuartal
                $sheet->getColumnDimension('J')->setWidth(12);  // Tahun

                // Style header title (row 1)
                $sheet->mergeCells('A1:I1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Style info section (rows 2-5) - make it bold
                $sheet->getStyle('A2:A5')->getFont()->setBold(true);

                // Style table header (row 7)
                $sheet->getStyle('A7:I7')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '90EE90'], // Light green
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Style data rows (from row 8 to end)
                if ($highestRow >= 8) {
                    // Border for all data cells
                    $sheet->getStyle('A7:I' . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                    ]);

                    // Center alignment for specific columns
                    $sheet->getStyle('E8:E' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Jumlah
                    $sheet->getStyle('H8:H' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Kuartal
                    $sheet->getStyle('I8:I' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Tahun

                    // Right alignment for price columns
                    $sheet->getStyle('F8:G' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Auto row height
                $sheet->getDefaultRowDimension()->setRowHeight(-1);
            },
        ];
    }
}
