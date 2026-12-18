<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div>
            <button type="submit"
                    style="border: #fff solid;border-radius: 4rem;padding: 0.85rem 2rem 0.85rem 2rem;background: #fff;color: #000;font-weight: 600;float: right;margin-top: 1.85rem;">
                Сохранить
            </button>
        </div>

    </form>
</x-filament-panels::page>
