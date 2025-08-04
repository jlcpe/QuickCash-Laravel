<?php

namespace App\Livewire\Company;

use Livewire\Component;
use App\Models\Company;
use App\Livewire\Traits\Alert;

class Create extends Component
{
    use Alert;

    public Company $company;

    public ?string $address = null;

    public ?string $capital = null;

    public bool $modal = false;

    public function mount(): void
    {
        $this->company = new Company();
    }
    
    public function render()
    {
        return view('livewire.company.create');
    }

    public function rules(): array
    {
        return [
            'company.name' => [
                'required',
                'string',
                'max:255'
            ],
            'company.address' => [
                'required',
                'string',
                'max:255'
            ],
            'company.capital' => [
                'required',
                'numeric',
            ],
        ];
    }

    public function save()
    {
        $this->validate();

        // Assuming you have a Company model and it has been imported
        $this->company->save();

        $this->dispatch('created');

        $this->reset();
        $this->company = new Company();

        $this->success();
    }

}
