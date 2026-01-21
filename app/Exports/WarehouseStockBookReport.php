<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class WarehouseStockBookReport implements FromView
{
    public function __construct(
        public array $data,
        public array $filters
    ) {}
    
    public function view(): View
    {
        return view('exports.warehouse-stock-book-report', [
            'data' => $this->data,
            'filters' => $this->filters
        ]);
    }
}
