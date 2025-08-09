<?php

namespace App\Livewire\Dashboard\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Models\CMS;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AdminLoginSection extends Component
{

    use WithFileUploads;
    public $primaryName = 'Admin Login Section', $primaryKeyLowercase = 'admin login section', $primaryKeyPlural = 'AdminLoginSections', $action = 'edit';
    public $image, $title, $subtitle, $oldImage;

    public function render()
    {
        $data = CMS::where('page', Page::DASHBOARD_LOGIN)->where('section', Section::LOGIN_SECTION_CONTENT)->first();
        if ($data) {
            $this->title = $data->title;
            $this->subtitle = $data->sub_title;
            $this->oldImage = $data->background_image;
        } else {
            $this->title = '';
            $this->subtitle = '';
            $this->oldImage = '';
        }
        return view('livewire.dashboard.c-m-s.admin-login-section')->layout('backend.app');
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $image = null;
        $imagePath = public_path($this->oldImage);
        if (!empty($this->image)) {
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Store new image
            $image = $this->image->store('dashboard/admin_login_section', 'public');
        } else {
            $image = $this->oldImage;
        }

        $data = CMS::updateOrCreate(
            ['page' => Page::DASHBOARD_LOGIN, 'section' => Section::LOGIN_SECTION_CONTENT],
            [
                'title' => $this->title,
                'sub_title' => $this->subtitle,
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
