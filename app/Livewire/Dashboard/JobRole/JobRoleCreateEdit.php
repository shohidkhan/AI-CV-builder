<?php

namespace App\Livewire\Dashboard\JobRole;

use App\Models\JobRole;
use Livewire\Component;
use Livewire\WithFileUploads;

class JobRoleCreateEdit extends Component
{
    use WithFileUploads;
    public $primaryName = 'Job Role', $primaryKeyLowercase = 'job-role', $primaryKeyPlural = 'Job Roles';
    public $dataId, $name;


       #[Url]
    public $action = '';

      public function mount($id = null)
    {
        $this->dataId = $id;
        if ($id) {
            $data = JobRole::find($id);
            if ($data) {
                $this->name = $data->name;
            } else {
                $this->reset();
            }
        } else {
            $this->action = 'create';
        }
    }

    public function render(){
        return view('livewire.dashboard.job-role.job-role-create-edit')->layout('backend.app');
    }

     public function save()
    {
        $this->validate([
            'name' => 'required|string|max:50',
        ]);

        // dd($this->template_thumbnail_image);

        if ($this->dataId) {
            $data = JobRole::find($this->dataId);



            if ($data) {
                $data->update([
                    'name' => $this->name,

                ]);
                $this->reset();
                $this->dispatch('success', [
                    'title' => "$this->primaryName Updated",
                    'type' => "success",
                ]);
            }
        } else {



            JobRole::create([
                'name' => $this->name,
            ]);
            $this->reset();
            $this->dispatch('success', [
                'title' => "$this->primaryName Created",
                'type' => "success",
            ]);
        }

        return redirect()->route('job-role.index');
    }
}
