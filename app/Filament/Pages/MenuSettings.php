<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class MenuSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $title = 'Menu';
    protected static ?string $navigationGroup = 'Bài viết';
    protected static string $view = 'filament.pages.menu-settings';
}
