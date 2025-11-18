<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    private Options $options;

    public function __construct()
    {
        $this->options = new Options();
        $this->options->set('isRemoteEnabled', true);
    }

    public function render(string $html): string
    {
        $dompdf = new Dompdf($this->options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();
        return $dompdf->output();
    }
}
