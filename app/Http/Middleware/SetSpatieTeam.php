<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSpatieTeam
{
      public function handle(Request $request, Closure $next): Response
      {
            // If we are inside a tenant context (Company Dashboard)
            if ($tenant = Filament::getTenant()) {
                  // Tell Spatie Permissions to check roles for THIS company
                  setPermissionsTeamId($tenant->id);
            }

            return $next($request);
      }
}
