<?php

namespace App\Helpers;

class OptionHelper
{
    public static function getJobTypes(){
        return [
            'Internship',
            'Freelance',
            'Full Time',
            'Part Time',
            'Temporary',
            'Volunteer'
        ];
    }

    public static function getJobLevels(){
        return [
            'Entry Level',
            'Mid Level',
            'Top Level'
        ];
    }

    public static function getQualifications(){
        return [
            'None',
            'SLC/SEE',
            'Intermediate',
            'Diploma',
            'Bachelors',
            'Masters',
            'PhD'
        ];
    }

    public static function getSalaryRanges(){
        return [
            'Negotiable',
            'Upto 20k',
            '20k to 50k',
            'Above 50k',
        ];
    }

    public static function getExperience(){
        return [
            'Less than 1 Year',
            '1 to 2 Years',
            '2 to 4 Years',
            'Above 4 Years',
        ];
    }

}
