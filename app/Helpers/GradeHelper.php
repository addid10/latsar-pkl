<?php

namespace App\Helpers;

class GradeHelper
{

    /**
     * @param string $finalScore
     * To convert final score to grade (A-E)
     * @input example 80
     * @output example A
     */
    public function convertToGrade(string $finalScore): string
    {
        if ($finalScore >= 80) {
            $grade = "A";
        } else if ($finalScore >= 77 && $finalScore < 80) {
            $grade = "A-";
        } else if ($finalScore >= 75 && $finalScore < 77) {
            $grade = "B+";
        } else if ($finalScore >= 70 && $finalScore < 75) {
            $grade = "B";
        } else if ($finalScore >= 66 && $finalScore < 70) {
            $grade = "B-";
        } else if ($finalScore >= 61 && $finalScore < 66) {
            $grade = "C+";
        } else if ($finalScore >= 55 && $finalScore < 61) {
            $grade = "C";
        } else if ($finalScore >= 50 && $finalScore < 55) {
            $grade = "D+";
        } else if ($finalScore >= 40 && $finalScore < 50) {
            $grade = "D";
        } else {
            $grade = "E";
        }

        return $grade;
    }

}
