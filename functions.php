<?php
/** Tukar nombor kepada format Ringgit | Convert a number to Ringgit format */ 
function formatRinggit(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

function getWorkshops(): array
{
    return [
        ['code' => 'BKL01','title' => 'Basic Git & GitHub','hours' => 3,'fee' => 30.00],
        ['code' => 'BKL02','title' => 'PHP for Beginners','hours' => 6,'fee' => 60.00],
        ['code' => 'BKL03','title' => 'Responsive Bootstrap','hours' => 4,'fee' => 45.50]
    ];
}

function totalFee(array $workshops): float
{
    $total = 0;

    foreach ($workshops as $workshop) {
        $total += $workshop['fee'];
    }

    return $total;
}