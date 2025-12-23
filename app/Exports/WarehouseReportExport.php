<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class WarehouseReportExport implements FromView
{
  public function __construct(
    public array $data,
    public array $filters
  ) {}

  public function view(): View
  {
    return view('exports.warehouse-report', [
      'data' => $this->data,
      'filters' => $this->filters
    ]);
  }
}

