<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyTenantTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if we are in a tenant context
        $tenant = Filament::getTenant();

        if ($tenant && $tenant->theme_color) {
            // Dynamically set the primary color
            // Filament uses the 'Color' class array (e.g. Color::Amber)
            // We map the string from DB to the Filament Color array

            $colorName = ucfirst($tenant->theme_color); // 'amber' -> 'Amber'

            // Usually Color::Amber is an array of shades. 
            // We can try to get the constant from the Color class dynamically.

            $color = match ($tenant->theme_color) {
                'amber' => Color::Amber,
                'blue' => Color::Blue,
                'cyan' => Color::Cyan,
                'emerald' => Color::Emerald,
                'fuchsia' => Color::Fuchsia,
                'gray' => Color::Gray,
                'green' => Color::Green,
                'indigo' => Color::Indigo,
                'lime' => Color::Lime,
                'orange' => Color::Orange,
                'pink' => Color::Pink,
                'purple' => Color::Purple,
                'red' => Color::Red,
                'rose' => Color::Rose,
                'sky' => Color::Sky,
                'teal' => Color::Teal,
                'violet' => Color::Violet,
                'yellow' => Color::Yellow,
                default => Color::Amber,
            };

            FilamentColor::register([
                'primary' => $color,
            ]);
        }

        return $next($request);
    }
}
