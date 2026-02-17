<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/evaluation/{name}/{prelim}/{midterm}/{final}', function ($name, $prelim, $midterm, $final) {

    $average = ($prelim + $midterm + $final) / 3;

    if ($average >= 90) {
        $letterGrade = 'A';
    } elseif ($average >= 80) {
        $letterGrade = 'B';
    } elseif ($average >= 70) {
        $letterGrade = 'C';
    } elseif ($average >= 60) {
        $letterGrade = 'D';
    } else {
        $letterGrade = 'F';
    }

    if ($average >= 75) {
        $remarks = 'Passed';
    } else {
        $remarks = 'Failed';
    }

    if ($average >= 98) {
        $award = 'With Highest Honors';
    } elseif ($average >= 95) {
        $award = 'With High Honors';
    } elseif ($average >= 90) {
        $award = 'With Honors';
    } else {
        $award = 'No Award';
    }

    return view('evaluation')
        ->with('name', $name)
        ->with('prelim', $prelim)
        ->with('midterm', $midterm)
        ->with('final', $final)
        ->with('average', $average)
        ->with('letterGrade', $letterGrade)
        ->with('remarks', $remarks)
        ->with('award', $award);
});