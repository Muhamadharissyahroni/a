<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MakeExportCommand extends Command
{
    protected $signature = 'make:export-geom {name}';
    protected $description = 'Generate export class and views for PDF and Excel';

    public function handle()
    {
        $name = $this->argument('name'); // Misal: Penduduk
        $slug = Str::kebab($name);       // => penduduk
        $className = Str::studly($name) . 'Export'; // PendudukExport

        $exportPath = app_path("Exports/{$className}.php");
        $viewDir = resource_path("views/export/{$slug}");
        $tableView = "{$viewDir}/table.blade.php";
        $pdfView = "{$viewDir}/pdf/content.blade.php";

        // Cek file export
        if (File::exists($exportPath)) {
            $this->error("Export class already exists: {$exportPath}");
            return;
        }

        // Buat class export
        File::ensureDirectoryExists(dirname($exportPath));
        File::put($exportPath, $this->getExportStub($name, $slug));
        $this->info("Created: {$exportPath}");

        // Buat view
        File::ensureDirectoryExists($viewDir);
        File::put($tableView, $this->getTableViewStub());
        File::ensureDirectoryExists("{$viewDir}/pdf");
        File::put($pdfView, $this->getPdfViewStub($slug));
        $this->info("Created: {$tableView}");
        $this->info("Created: {$pdfView}");
    }

    protected function getExportStub($name, $slug)
    {
        $className = Str::studly($name) . 'Export';
        return <<<PHP
<?php

namespace App\Exports;

use App\Helper\ExcelExport;
use App\Helper\PdfExport;

class {$className}
{
    public \$data;
    public \$fileName;
    public \$title;

    public function __construct(\$data, \$fileName, \$title = null)
    {
        \$this->data = \$data;
        \$this->fileName = \$fileName;
        \$this->title = \$title;
    }

    public function excel()
    {
        \$excel = new ExcelExport(
            \$this->data,
            \$this->fileName,
            'export.{$slug}.table'
        );

        return \$excel->export();
    }

    public function pdf()
    {
        \$pdf = new PdfExport(
            \$this->data,
            \$this->fileName,
            'export.{$slug}.pdf.content',
            \$this->title
        );

        return \$pdf->export();
    }
}
PHP;
    }

    protected function getTableViewStub()
    {
        return <<<BLADE
<table class="table table-zebra w-full">
  <thead>
    <tr>
      <!-- isi header -->
    </tr>
  </thead>
  <tbody>
    @foreach (\$data as \$item)
    <tr>
      <!-- isi body -->
    </tr>
    @endforeach
  </tbody>
</table>
BLADE;
    }

    protected function getPdfViewStub($slug)
    {
        return <<<BLADE
@extends('export.index')
@section('content')
<style>
    th {
        background-color: #f8b92c;
        color: white;
    }
    .title {
        display: flex;
        align-items: center;
        flex-direction: column;
        margin-bottom: 20px;
        width: 100%;
        justify-content: center;
    }
    .title img {
        width: 150px;
        height: 150px;
    }
    .title h1 {
        text-align: center;
        padding: 10px;
        border-radius: 5px;
    }
</style>
<div class="container">
    <div class="title">
        @php
            \$logo = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('assets/img/logo.png')));
        @endphp
        <div style="text-align: center; margin-bottom: 10px;">
            <img src="{{ \$logo }}" alt="Logo" style="width: 120px; height: auto;">
        </div>

        <h1>{{ \$title }}</h1>
    </div>

    @include('export.{$slug}.table', ['data' => \$data])
</div>
<footer class='footer'>
    <p style='text-align: center; margin-bottom: 5px'>
        Copyright &copy; {{ config('app.name') }} {{ date('Y') }}
    </p>
</footer>
@endsection
BLADE;
    }
}
