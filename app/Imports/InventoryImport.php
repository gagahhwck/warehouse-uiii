<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class InventoryImport implements ToCollection
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        ini_set('max_execution_time', '3600');
        set_time_limit(3600);

        $heading = [];
        $heading[2] = 'Kode Satker';
        $heading[3] = 'Nama Satker';
        $heading[4] = 'Kode Barang';
        $heading[5] = 'Nama Barang';
        $heading[6] = 'NUP';
        $heading[7] = 'Kondisi';
        $heading[8] = 'Merk/Tipe';
        $heading[9] = 'Tgl Rekam Pertama';
        $heading[10] = 'Tgl Perolehan';
        $heading[11] = 'Nilai Perolehan Pertama';
        $heading[12] = 'Nilai Mutasi';
        $heading[13] = 'Nilai Perolehan';
        $heading[14] = 'Nilai Penyusutan';
        $heading[15] = 'Nilai Buku';
        $heading[16] = 'KUANTITAS';
        $heading[17] = 'Jml Foto';
        $heading[18] = 'Status Penggunaan';
        $heading[19] = 'Status Pengelolaan';

        if ($heading != $collection[1]->toArray()) {
            return back()->with('error', 'Data tidak sesuai');
        }

        unset($collection[0]);
        unset($collection[1]);
        unset($collection[2]);
        set_time_limit(0);

        $response = http_request('post',config('api.lms'). '/inventory/import', ['data' => $collection]);
        $result = json_decode($response->getBody());
        return response()->json($result, $response->status());
    }
}
