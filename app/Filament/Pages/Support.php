<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class Support extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';
    protected string $view = 'filament.pages.support';
}
