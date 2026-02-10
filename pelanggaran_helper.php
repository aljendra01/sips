<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function tingkat_pelanggaran($point)
{
    if ($point <= 4) {
        return 'Ringan';
    } elseif ($point <= 8) {
        return 'Sedang';
    } else {
        return 'Berat';
    }
}
