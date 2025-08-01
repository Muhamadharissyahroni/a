<?php

namespace App\Helper;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class ExcelExport implements FromView, WithEvents, ShouldAutoSize
{
    public $data; // data
    public string $fileName = ''; // File Name Export
    public string $locationView = ''; // Location View for tabel Excel

    /**
     * Summary of __construct
     * @param mixed $data
     * @param mixed $fileName
     * @param mixed $locationView
     */
    public function __construct($data, $fileName, $locationView)
    {
        $this->data = $data;
        $this->fileName = "$fileName.xlsx";
        $this->locationView = $locationView;
    }

    /**
     * Summary of view
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): \Illuminate\Contracts\View\View
    {
        return view($this->locationView, [
            'data' => $this->data,
        ]);
    }

    /**
     * Summary of registerEvents
     * @return (callable(AfterSheet ):void)[]
     */
    public function registerEvents(): array
    {
        return [
            // Sheet 1 and Styling Excel Row Coloumn in style css an auto Height column in Excel
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $range = "A1:" . $highestColumn . $highestRow;

                $sheet->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => Color::COLOR_BLACK],
                        ],
                    ],
                ]);
            },
        ];
    }

    /**
     * Summary of export
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export()
    {
        return Excel::download($this, $this->fileName);
    }

}

