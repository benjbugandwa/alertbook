<?php

function IsFutureDate($date_)
{
    $mydate = new DateTime($date_);
    $now = new DateTime();

    $interval = $mydate->diff($now);


    $jours = $interval->d;
    if ($jours > 0) {
        return false;
    } else {

        return true;
    }
}

function IsDate2BeforeDate1($date1, $date2)
{
    $d1 = new DateTime($date1);
    $d2 = new DateTime($date2);

    $interval = $d2->diff($d1);

    $jours = $interval->d;

    if ($jours > 0) {

        return false;
    } else {

        return true;
    }
}
