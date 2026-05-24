<?php
namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrService
{
    public static function generate(string $text, string $targetPath): void
    {
        if (!class_exists(QrCode::class)) {
            file_put_contents($targetPath, 'QR:' . $text);
            return;
        }
        $qrCode = new QrCode($text);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $result->saveToFile($targetPath);
    }
}
