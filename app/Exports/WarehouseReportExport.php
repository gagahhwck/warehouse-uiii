<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class WarehouseReportExport implements FromView, ShouldAutoSize
{

    protected $filters;
    protected $data;

    public function __construct(array $data, array $filters)
    {
        $this->data = $data;
        $this->filters = $filters;
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        return view('exports.warehouse-report', [
            'data' => $this->data,
            'filters' => $this->filters,
        ]);
    }
}
