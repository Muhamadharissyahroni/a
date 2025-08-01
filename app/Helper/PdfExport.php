<?php

namespace App\Helper;

use Mpdf\Mpdf;

class PdfExport
{
	protected $data; // This Data on view
	protected string $title; // View On title in Pdf Export
	protected string $fileName; // File Name Export Pdf
	protected string $locationView ; // Location View for export Pdf

    /**
     * Summary of __construct
     * @param mixed $data
     * @param mixed $fileName
     * @param mixed $locationView
     * @param mixed $title
     */
	public function __construct($data, $fileName, $locationView, $title = null)
	{
		$this->data = $data;
		$this->fileName = "$fileName.pdf";
		$this->locationView = $locationView;
		$this->title = $title;
	}

    /**
     * Summary of export
     * @return mixed|\Symfony\Component\HttpFoundation\StreamedResponse
     */
	public function export()
	{
		$mpdf = new Mpdf();

		$html = view($this->locationView, [
			'data' => $this->data,
			'title' => $this->title,
		])->render();

		$mpdf->WriteHTML($html);
		return response()->stream(
			function () use ($mpdf) {
				$mpdf->Output('', 'I');
			},
			200,
			[
				'Content-Type' => 'application/pdf',
				'Content-Disposition' => "inline; filename=\"{$this->fileName}\"",
			]
		);
	}
}

