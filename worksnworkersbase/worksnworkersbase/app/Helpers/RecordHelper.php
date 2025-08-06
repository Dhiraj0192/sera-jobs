<?php

namespace App\Helpers;
use App\Models\GuestCv;
use App\Models\EmployerDetail;
use App\Models\Job;

class RecordHelper
{
    public static function getTotalCVSubmitted() {
        $total = GuestCV::count();

        return $total;
    }

    public static function getTotalCompanies() {
        $total = EmployerDetail::count();

        return $total;
    }

    public static function getTotalViews() {
        $total = Job::sum('views');

        return $total;
    }
}

?>