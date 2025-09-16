<?php

namespace App\Livewire\Dashboard\ResumeTemplate;

use App\Models\ResumeTemplate;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

class ResumeTemplateCreateEdit extends Component
{
    use WithFileUploads;
    public $primaryName = 'Resume Template', $primaryKeyLowercase = 'resume-template', $primaryKeyPlural = 'Resume Templates';


    public $dataId, $template_name, $title,$html_structure,$template_thumbnail_image,$template_full_image,$old_thumbnail_image,$old_full_image;

    #[Url]
    public $action = '';

    public function mount($id = null){
        $this->dataId = $id;
        if ($id) {
            $data = ResumeTemplate::find($id);
            // dd($data);
            if ($data) {
                $this->old_thumbnail_image = $data->template_thumbnail_image;
                $this->old_full_image = $data->template_full_image;
                $this->action = 'edit';
                $this->template_name = $data->template_name;
                $this->title = $data->title;
                $this->html_structure = $data->html_structure;
            } else {
                $this->reset();
            }
        } else {
            $this->action = 'create';
        }
    }

    public function render()
    {
        return view('livewire.dashboard.resume-template.resume-template-create-edit')->layout('backend.app');
    }


    public function save(){
        $this->validate([
            'template_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'html_structure' => 'required|string',
            'template_thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'template_full_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        // dd($this->template_thumbnail_image);

        if ($this->dataId) {
            $data = ResumeTemplate::find($this->dataId);

            $template_thumbnail_image = null;
            $imagePath = public_path($data->template_thumbnail_image);
            if (!empty($this->template_thumbnail_image)) {
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }

                // Store new image
                $template_thumbnail_image = $this->template_thumbnail_image->store('resume_template', 'public');
            } else {
                $template_thumbnail_image = $data->template_thumbnail_image;
            }

            $template_full_image = null;
            $template_full_image_path = public_path($data->template_full_image);
            if (!empty($this->template_full_image)) {
                if (File::exists($template_full_image_path)) {
                    File::delete($template_full_image_path);
                }

                // Store new image
                $template_full_image = $this->template_full_image->store('resume_template', 'public');
            } else {
                $template_full_image = $data->template_full_image;
            }

            if ($data) {
                $data->update([
                    'template_name' => $this->template_name,
                    'title' => $this->title,
                    'html_structure' => $this->html_structure,
                    'template_thumbnail_image' => $this->template_thumbnail_image ? "storage/" . $template_thumbnail_image : $data->template_thumbnail_image,
                    'template_full_image' => $this->template_full_image ? "storage/" . $template_full_image : $data->template_full_image,
                ]);
                $this->reset();
                $this->dispatch('success', [
                    'title' => "$this->primaryName Updated",
                    'type' => "success",
                ]);
            }
        } else {

            if(!empty($this->template_thumbnail_image)){
                $template_thumbnail_image = $this->template_thumbnail_image->store('resume_template', 'public');
            }
            if(!empty($this->template_full_image)){
                $template_full_image = $this->template_full_image->store('resume_template', 'public');
            }


            ResumeTemplate::create([
                'template_name' => $this->template_name,
                'title' => $this->title,
                'html_structure' => $this->html_structure,
                'template_thumbnail_image' => "storage/" . $template_thumbnail_image,
                'template_full_image' => "storage/" . $template_full_image,
            ]);
            $this->reset();
            $this->dispatch('success', [
                'title' => "$this->primaryName Created",
                'type' => "success",
            ]);
        }

        return redirect()->route('resumeTemplate.index');
    }
}
