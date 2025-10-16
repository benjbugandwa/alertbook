<?php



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

function GetDateParts($date)
{
    $parts = explode('-', $date);

    $year = (int)$parts[0];
    $month = (int)$parts[1];
    $day = (int)$parts[2];

    return $parts;
}

function DateToInt($date)
{
    $entier = (int)($date->format('Y') * 10000 + $date->format('m') * 100 + $date->format('d'));
    return $entier;
}

function estPosterieur($date1, $date2)
{
    // Convertir les deux dates en objets DateTime
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);

    // Comparer les dates
    return $datetime2 > $datetime1;
}



//echo GetDateParts('2025-10-12');
//var_dump(GetDateParts('2025-01-01'));
$date = new DateTime();
//echo DateToInt($date);
//echo $date->format('d/m/Y');
//echo estPosterieur($date->format('YYYY-mm-dd'), '2025-07-30');
$date1 = "2023-01-15";
$date2 = "2023-05-20";
//var_dump(estPosterieur($date1, $date2));
$result = estPosterieur($date1, $date2);
echo $result;
