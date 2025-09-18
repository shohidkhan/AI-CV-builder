<?php

namespace App\Livewire\Dashboard\Category;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

class CategoryEdit extends Component
{
      use WithFileUploads;
    public $primaryName = 'Useful Link', $primaryKeyLowercase = 'useful link', $primaryKeyPlural = 'useful links';

    public $name;
    public $dataId;


    #[Url]
    public $action = '';
    public $features = [];
    public function render()
    {
        return view('livewire.dashboard.category.category-edit')->layout('backend.app');
    }


    public function mount($id = null){
        $this->dataId = $id;

        // dd($id);
        if ($id) {
            $data = Category::find($id);
            // dd($data);
            if ($data) {
                $this->name  = $data->name;
            } else {
                $this->reset();
            }
        } else {
            $this->action = 'create';
        }
    }

    public function save(){

        $this->validate([
            'name' => 'required|string|max:255',
        ]);

            if ($this->dataId) {
                // Update existing plan
                $data = Category::find($this->dataId);

                if ($data) {
                    $data->update([
                        'name' => $this->name,
                    ]);
                }
            } else {
                $subscriptionPlan = Category::create([
                    'name' => $this->name,
                ]);

            }

            $this->reset();
            $this->dispatch('success', [
                'title' => $this->dataId ? "$this->primaryName Updated" : "$this->primaryName Created",
                'type' => "success",
            ]);

            return redirect()->route('category.index');

    }
}
