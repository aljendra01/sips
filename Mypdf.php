<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once(FCPATH . 'assets/AdminLTE-3.0.5/dompdf/autoload.inc.php');

use Dompdf\Dompdf;

class Mypdf {

    protected $ci;

    public function __construct(){
        $this->ci =& get_instance();
    }

    public function generate($html, $filename, $orientation = 'portrait', $paper = 'A4'){

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        if (ob_get_length()) {
            ob_clean();
        }

        $dompdf->stream($filename . '.pdf', array('Attachment' => 0));
    }
}
