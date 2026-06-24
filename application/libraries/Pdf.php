<?php
use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf
{
    public function createPDF($html, $filename = '', $stream = TRUE, $paper = 'A4', $orientation = 'portrait')
    {
        require_once APPPATH . '../vendor/autoload.php'; // load Dompdf via composer

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        if ($stream) {
            $dompdf->stream($filename . ".pdf", array("Attachment" => false )); // open in browser
        } else {
            return $dompdf->output();
        }
    }
}
