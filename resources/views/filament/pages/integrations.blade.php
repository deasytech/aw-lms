<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Zoom</x-slot>
            <x-slot name="description">Server-to-Server OAuth app used to auto-create Zoom meetings for Live Trainings.</x-slot>

            <div class="flex items-center gap-2">
                @if($this->getZoomConnected())
                    <x-filament::badge color="success">Configured</x-filament::badge>
                    <span class="text-sm text-gray-500">Zoom credentials are set. Use "Configure Zoom" above to change them.</span>
                @else
                    <x-filament::badge color="danger">Not configured</x-filament::badge>
                    <span class="text-sm text-gray-500">Use the "Configure Zoom" button above to enter your credentials.</span>
                @endif
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Google Calendar / Meet</x-slot>
            <x-slot name="description">Connect a Google account to auto-create Google Meet links for Live Trainings.</x-slot>

            <div class="flex items-center gap-2">
                @if($this->getGoogleConnected())
                    <x-filament::badge color="success">Connected</x-filament::badge>
                    <span class="text-sm text-gray-500">Google Calendar is connected and ready to use.</span>
                @else
                    <x-filament::badge color="danger">Not connected</x-filament::badge>
                    <span class="text-sm text-gray-500">Use the "Connect Google Calendar" button above to authorize access.</span>
                @endif
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
