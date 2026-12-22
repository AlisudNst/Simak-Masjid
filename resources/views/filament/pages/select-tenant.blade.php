<x-filament-panels::page>

    <div class="max-w-xl">

        <form wire:submit="save">

            {{ $this->form }}

            <div class="mt-6">
                <x-filament::button
                    type="submit"
                    icon="heroicon-o-check"
                >
                    Gunakan Masjid Ini
                </x-filament::button>
            </div>

        </form>

    </div>

</x-filament-panels::page>