<?php

namespace App\Livewire\Dashboard\SocialMedia;

use App\Models\SocialMedia;
use Livewire\Component;
use Livewire\Attributes\Url;

class SocialMediaCreateEdit extends Component
{
    public $primaryName = 'Social Media', $primaryKeyLowercase = 'social-media', $primaryKeyPlural = 'Social Media';


    public $dataId, $social_media, $link;

    #[Url]
    public $action = '';

      public function mount($id = null)
    {
        $this->dataId = $id;
        if ($id) {
            $data = SocialMedia::find($id);
            if ($data) {
                $this->social_media = $data->social_media;
                $this->link = $data->link;
            } else {
                $this->reset();
            }
        } else {
            $this->action = 'create';
        }
    }
    public function render()
    {
        return view('livewire.dashboard.social-media.social-media-create-edit')->layout('backend.app');
    }

    public function save()
    {
        $this->validate([
            'social_media' => 'required|string|max:255',
            'link' => 'required|url',
        ]);

        if ($this->dataId) {
            $data = SocialMedia::find($this->dataId);
            if ($data) {
                $data->update([
                    'social_media' => $this->social_media,
                    'link' => $this->link,
                ]);
                $this->reset();
                $this->dispatch('success', [
                    'title' => "$this->primaryName Updated",
                    'type' => "success",
                ]);
            }
        } else {
            SocialMedia::create([
                'social_media' => $this->social_media,
                'link' => $this->link,
            ]);
            $this->reset();
            $this->dispatch('success', [
                'title' => "$this->primaryName Created",
                'type' => "success",
            ]);
        }

        return redirect()->route('setting.socialMedia');
    }

}
