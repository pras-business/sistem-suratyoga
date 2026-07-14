<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$phpWord = new \PhpOffice\PhpWord\PhpWord();
$section = $phpWord->addSection();
$section->addText('SURAT KETERANGAN DESA');
$section->addText('Nomor: ${nomor_surat}');
$section->addText('Nama: ${nama}');
$section->addText('NIK: ${nik}');
$section->addText('QR Code:');
$section->addText('${qrcode}');

$templateDir = storage_path('app/public/template');
if(!file_exists($templateDir)) {
    mkdir($templateDir, 0777, true);
}

$objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
$objWriter->save($templateDir . '/template_surat.docx');

\App\Models\JenisSurat::query()->update(['template_surat' => 'template/template_surat.docx']);
echo "Template created and database updated!\n";
