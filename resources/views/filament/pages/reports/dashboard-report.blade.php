<x-filament-panels::page>
    {{-- Widgets are manually rendered here in the body --}}
    <x-filament-widgets::widgets :widgets="$this->getWidgets()" :columns="$this->getHeaderWidgetsColumns()" />
</x-filament-panels::page>
