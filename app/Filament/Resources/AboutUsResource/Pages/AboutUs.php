<?php

namespace App\Filament\Resources\AboutUsResource\Pages;

use App\Filament\Resources\AboutUsResource;
use Filament\Resources\Pages\Page;

class AboutUs extends Page
{
    protected static string $resource = AboutUsResource::class;

    protected static string $view = 'filament.resources.about-us-resource.pages.about-us';
}
