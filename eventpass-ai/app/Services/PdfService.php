<?php
namespace App\Services;

use Dompdf\Dompdf;

class PdfService
{
    public static function generateTicket(array $participant, string $qrPath, string $outPath): void
    {
        $html = '<h1>EVENTPASS AI Ticket</h1>'
            . '<p>Evento: ' . htmlspecialchars($participant['event_title']) . '</p>'
            . '<p>Nome: ' . htmlspecialchars($participant['first_name'] . ' ' . $participant['last_name']) . '</p>'
            . '<p>Email: ' . htmlspecialchars($participant['email']) . '</p>'
            . '<p>QR: ' . htmlspecialchars($qrPath) . '</p>';

        if (!class_exists(Dompdf::class)) {
            file_put_contents($outPath, strip_tags($html));
            return;
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        file_put_contents($outPath, $dompdf->output());
    }
}
