<div>
    <x-button :text="__('Create New Company')" wire:click="$toggle('modal')" sm />

    <x-modal :title="__('Create New Company')" wire x-on:open="setTimeout(() => $refs.name.focus(), 250)">
        <form id="company-create" wire:submit="save" class="space-y-4">
            <div>
                <x-input label="{{ __('Name') }} *" x-ref="name" wire:model="company.name" required />
            </div>

            <div>
                <x-input label="{{ __('Address') }} *" wire:model="company.address" required />
            </div>
            <div>
                <x-input label="{{ __('Capital') }} *" wire:model="company.capital" required />
            </div>
            
        </form>
        <x-slot:footer>
            <x-button type="submit" form="company-create">
                @lang('Save')
            </x-button>
        </x-slot:footer>
    </x-modal>
</div>
