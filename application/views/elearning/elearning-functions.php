<?php 

function scoreToLevel($scr) {
    /* 
    0 = tidak bisa jawab
    1 = jawab tapi salah
    2 = jawab tapi kurang sesuai/tepat
    3 = jawab sesuai tapi kurang lengkap
    4 = jawab lengkap, kurang jelas atau membuat ambigu
    5 = jawaban clear
    */
    $clr = '';
    $stat = '';
    switch ($scr) {
        case 5:
            $clr = 'success';
            $stat = 'Lengkap & Jelas';
            $rto = 100;
            break;
        case 4:
            $clr = 'info';
            $stat = 'Lengkap & Kurang Jelas';
            $rto = 80;
            break;
        case 3:
            $clr = 'warning';
            $stat = 'Kurang Lengkap/Jelas';
            $rto = 60;
            break;
        case 2:
            $clr = 'fuchsia';
            $stat = 'Kurang Lengkap';
            $rto = 40;
            break;
        case 1:
            $clr = 'danger';
            $stat = 'Jawaban Salah';
            $rto = 20;
            break;
        default:
            $clr = 'black';
            $stat = 'Tidak Tahu';
            $rto = 10;
            break;
     }

     $teks = '<div class="col-sm-auto"><div><span class="badge">' . $stat . ' <span class="text-muted"></span></div><span class="ml-1 float-right h6 text-' . $clr . '"> </span><div class="progress-group"><div class="progress" style="min-height: 18px;"><div class="progress-bar bg-'. $clr .'" style="width:' . $rto . '%; height: 100%;">' . $scr . '</div> </div></div></div>';
    return $teks;
}