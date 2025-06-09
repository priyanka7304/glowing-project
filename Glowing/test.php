<?php
function getCurrentWeekDatesInMarch() {
    $currentYear = date("Y");
    $currentWeek = date("W");
    $dates = [];

    for ($day = 0; $day < 7; $day++) {
        $date = date("Y-m-d", strtotime("$currentYear-W$currentWeek-$day"));
        if (date("m", strtotime($date)) == 3) { // Check if the date is in March
            $dates[] = $date;
        }
    }
    return $dates;
}

$weekDates = getCurrentWeekDatesInMarch();
echo "<pre>";
print_r($weekDates);
?>
