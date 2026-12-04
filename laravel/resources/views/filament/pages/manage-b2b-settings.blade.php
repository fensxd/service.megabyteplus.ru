<x-filament-panels::page>
    <form wire:submit="save" 
          style="display: flex;flex-wrap: nowrap;flex-direction: column;gap: 2.5rem;"
    >
        {{ $this->form }}

        <button type="submit" 
                style="border: #fff solid;border-radius: 4rem;padding: 0.85rem;background: #fff;color: #000;font-weight: 600;margin-left: auto;padding-left: 2rem;padding-right: 2rem;"
        >
            Сохранить
        </button>
    </form>
</x-filament-panels::page>