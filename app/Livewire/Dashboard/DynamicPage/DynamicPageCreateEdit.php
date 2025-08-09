<?php

namespace App\Livewire\Dashboard\DynamicPage;

use App\Models\DynamicPage;
use Livewire\Component;
use Livewire\Attributes\Url;

class DynamicPageCreateEdit extends Component
{
    public $primaryName = 'Dynamic Page', $primaryKeyLowercase = 'dynamic-page', $primaryKeyPlural = 'Dynamic Pages';

    public $dataId, $page_title, $page_content;

    #[Url]
    public $action = '';

    public function mount($id = null)
    {
        $this->dataId = $id;
        if ($id) {
            $data = DynamicPage::find($id);
            if ($data) {
                $this->page_title = $data->page_title;
                $this->page_content = $data->page_content;
            } else {
                $this->reset();
            }
        } else {
            $this->action = 'create';
        }
    }

    public function save()
    {
        $this->validate([
            'page_title' => 'required|string|max:255',
            'page_content' => 'required|string|max:1000',
        ]);

        if ($this->dataId) {
            $data = DynamicPage::find($this->dataId);
            if ($data) {
                $data->update([
                    'page_title' => $this->page_title,
                    'page_content' => $this->page_content,
                ]);
                $this->reset();
                $this->dispatch('success', [
                    'title' => "$this->primaryName Updated",
                    'type' => "success",
                ]);
            }
        } else {
            DynamicPage::create([
                'page_title' => $this->page_title,
                'page_content' => $this->page_content,
            ]);
            $this->reset();
            $this->dispatch('success', [
                'title' => "$this->primaryName Created",
                'type' => "success",
            ]);
        }

        return redirect()->route('dynamicPages.index');
    }

    public function render()
    {
        return view('livewire.dashboard.dynamic-page.dynamic-page-create-edit')->layout('backend.app');
    }
}
