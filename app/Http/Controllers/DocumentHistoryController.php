<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Cell;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Table;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportDocumentHistory;
use PhpOffice\PhpWord\Style\Paragraph;

class DocumentHistoryController extends Controller
{
    private function getInvoiceDetail()
    {
      ini_set('memory_limit', '-1');
      $response = json_decode(http_request('get', '/invoice-detail', array_merge(['include' => 'invoice.user.mapping_employee_user.employee.position_history.position,warehouse'],request()->all())));
      return $response;
    }

    public function index()
    {
      $response = $this->getInvoiceDetail();
      dd($response);
      return view('content.document-history.index', compact('response'));
    }

    public function export()
    {
      ini_set('memory_limit', '-1');
      return Excel::download(new ExportDocumentHistory, 'Document History-'.date('now').'.xlsx');
    }

    public function print()
    {
      $response = $this->getInvoiceDetail();
      return view('content.document-history.print', compact('response'));
    }

    public function word()
    {
      $data = $this->getInvoiceDetail();

        $invoices = $data->data;

        $phpWord = new PhpWord();
        $section = $phpWord->addSection([
          'orientation' => 'landscape',
          'paperSize' => 'A4'
        ]);

        $section->addText('Invoice Detail', [
            'bold' => true,
            'size' => 16
        ], [
            'alignment' => 'center'
        ]);

        // Spasi sebelum tabel
        $section->addTextBreak(1);

        // Gaya tabel
        $styleTable = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 50
        ];
        $phpWord->addTableStyle('Invoice Table', $styleTable);

        // Buat tabel
        $table = $section->addTable('Invoice Table');

        // Header tabel
        $headerStyle = [
            'bold' => true,
            'color' => 'FFFFFF',
            'bgColor' => '4D93D9'
        ];

        $table->addRow();
        $headers = ['TANGGAL CEKOUT', 'NO. INVOICE', 'NAMA', 'DIVISI', 'NAMA BARANG', 'JUMLAH BARANG', 'KETERANGAN'];
        foreach ($headers as $header) {
            $table->addCell(2000, ['bgColor' => '4D93D9', 'valign' => 'center'])
                ->addText($header, $headerStyle, ['alignment' => 'center']);
        }

        foreach ($invoices as $item) {
            $table->addRow();
            $table->addCell(2000)->addText(date('d M Y', strtotime($item->created_at ?? '')));
            $table->addCell(2000)->addText($item->invoice->invoice_number ?? '');
            $table->addCell(2000)->addText($item->invoice->user->name ?? '');
            $table->addCell(2000)->addText($item->invoice->user->mapping_employee_user->employee->position_history->position->detail_name ?? '');
            $table->addCell(2000)->addText($item->warehouse->product_name ?? '');
            $table->addCell(2000)->addText($item->quantity ?? '');
            $table->addCell(2000)->addText($item->invoice->reason ?? '');
        }

        // Simpan ke dalam file sementara
        $fileName = 'Recap Document '.date('d-m-y').'.docx';
        $tempFile = storage_path($fileName);
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return file sebagai response download
        return response()->download($tempFile)->deleteFileAfterSend(true);

    }
}
