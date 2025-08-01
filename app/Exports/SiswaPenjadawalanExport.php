<?php

namespace App\Exports;

use App\Helper\ExcelExport;
use App\Helper\PdfExport;

class SiswaPenjadawalanExport
{
    public $data;
    public $fileName;
    public $title;

    public function __construct($data, $fileName, $title = null)
    {
        $this->data = $data;
        $this->fileName = $fileName;
        $this->title = $title;
    }

    public function excel()
    {
        $excel = new ExcelExport(
            $this->data,
            $this->fileName,
            'export.siswa-penjadawalan.table'
        );

        return $excel->export();
    }

    public function pdf()
    {
        $pdf = new PdfExport(
            $this->data,
            $this->fileName,
            'export.siswa-penjadawalan.pdf.content',
            $this->title
        );

        return $pdf->export();
    }
}