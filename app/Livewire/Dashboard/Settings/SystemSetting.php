<?php

namespace App\Livewire\Dashboard\Settings;

use App\Models\SystemSetting as ModelsSystemSetting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SystemSetting extends Component
{
    use WithFileUploads;

     public $primaryName = 'System Setting', $primaryKeyLowercase = 'system_setting', $primaryKeyPlural = 'System Settings', $action = 'edit';

     public $title,$email,$system_name,$copyright_text,$oldLogo,$oldFavicon,$logo,$favicon,$description;
    public function render()
    {
        $data =  ModelsSystemSetting::first();

        // dd($data);

        if($data){
            $this->title = $data->title;
            $this->email = $data->email;
            $this->system_name = $data->system_name;
            $this->copyright_text = $data->copyright_text;
            $this->oldLogo = $data->logo;
            $this->oldFavicon = $data->favicon;
            $this->description = $data->description;
        }else{
            $this->title = '';
            $this->email = '';
            $this->system_name = '';
            $this->copyright_text = '';
            $this->oldLogo = '';
            $this->oldFavicon = '';
            $this->description = '';
        }

        return view('livewire.dashboard.settings.system-setting')->layout('backend.app');
    }


    public function save(){
        $this->validate([
            'title' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'system_name' => 'nullable|string|max:255',
            'copyright_text' => 'nullable|string|max:255',
            'logo' => 'nullable|image',
            'favicon' => 'nullable|image',
            'description' => 'nullable|string|max:255',
        ]);



        $image = null;
        $imagePath = public_path($this->oldLogo);
        if (!empty($this->logo)) {
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Store new image
            $image = $this->logo->store('dashboard/system_setting', 'public');
        } else {
            $image = $this->oldLogo;
        }

        $faviconName = null;
        $imagePath = public_path($this->oldFavicon);
        if (!empty($this->favicon)) {
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Store new image
            $faviconName = $this->favicon->store('dashboard/system_setting', 'public');
        } else {
            $faviconName = $this->oldFavicon;
        }


// dd($image,$faviconName);
            ModelsSystemSetting::updateOrCreate(
                ['id' => 1],
                [
                    'title' => $this->title,
                    'email' => $this->email,
                    'system_name' => $this->system_name,
                    'copyright_text' => $this->copyright_text,
                    'logo' => $this->logo ? "storage/" . $image : $image,
                    'favicon' => $this->favicon ? "storage/" . $faviconName : $faviconName,
                    'description' => $this->description,
                ]
            );

            $this->dispatch('success', [
            'title' => 'Data Updated',
            'type' => "success",
        ]);

    }
}
