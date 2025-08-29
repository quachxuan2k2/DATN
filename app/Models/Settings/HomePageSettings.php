<?php

namespace App\Models\Settings;

class HomePageSettings extends Settings
{
    static public function group(): string
    {
        return "home_page";
    }
}
