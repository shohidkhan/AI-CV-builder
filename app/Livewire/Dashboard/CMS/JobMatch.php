<?php

namespace App\Livewire\Dashboard\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Models\CMS;
use File;
use Livewire\Component;
use Livewire\WithFileUploads;

class JobMatch extends Component
{
     use WithFileUploads;
    public $primaryName = 'Job Match', $primaryKeyLowercase = 'job match', $primaryKeyPlural = 'Job Matches', $action = 'edit';
    public $image, $title, $subtitle, $button_text, $button_link, $oldImage;
    public function render()
    {
         $data = CMS::where('page', Page::HOME)->where('section', Section::JOB_MATCH)->first();
        if ($data) {
            $this->title = $data->title;
            $this->subtitle = $data->sub_title;
            $this->button_text = $data->button_text;
            $this->button_link = $data->button_link;
            $this->oldImage = $data->background_image;
        } else {
            $this->title = '';
            $this->subtitle = '';
            $this->button_text = '';
            $this->button_link = '';
            $this->oldImage = '';
        }
        return view('livewire.dashboard.c-m-s.job-match')->layout('backend.app');
    }


    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'button_text' => 'required|string|max:100',
            'button_link' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        $image = null;
        $imagePath = public_path($this->oldImage);
        if (!empty($this->image)) {
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Store new image
            $image = $this->image->store('home/job_match', 'public');
        } else {
            $image = $this->oldImage;
        }

        $data = CMS::updateOrCreate(
            ['page' => Page::HOME, 'section' => Section::JOB_MATCH],
            [
                'title' => $this->title,
                'sub_title' => $this->subtitle,
                'button_text' => $this->button_text,
                'button_link' => $this->button_link,
                'background_image' => "storage/" . $image,
                'status' => 'active',
            ]
        );

        $this->dispatch('success', [
            'title' => 'Data Updated',
            'type' => "success",
        ]);
    }
}
