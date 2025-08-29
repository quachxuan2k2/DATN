<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrgChartSettings extends Settings
{
    use HasFactory;

    static public function group(): string
    {
        return "org_chart";
    }
}
