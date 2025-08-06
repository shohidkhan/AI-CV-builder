<?php

namespace App\Livewire\Dashboard\FAQ;

use App\Models\FAQ;
use Livewire\Component;
use Livewire\Attributes\Url;

class FaqCreateEdit extends Component
{
    public $primaryName = 'FAQ', $primaryKeyLowercase = 'faq', $primaryKeyPlural = 'Faqs';
    public $dataId, $question, $answer;

    #[Url]
    public $action = '';

    public function mount($id = null)
    {
        $this->dataId = $id;
        if ($id) {
            $data = FAQ::find($id);
            if ($data) {
                $this->question = $data->question;
                $this->answer = $data->answer;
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
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:1000',
        ]);

        if ($this->dataId) {
            $data = FAQ::find($this->dataId);
            if ($data) {
                $data->update([
                    'question' => $this->question,
                    'answer' => $this->answer,
                ]);
                $this->reset();
                $this->dispatch('success', [
                    'title' => "$this->primaryName Updated",
                    'type' => "success",
                ]);
            }
        } else {
            FAQ::create([
                'question' => $this->question,
                'answer' => $this->answer,
            ]);
            $this->reset();
            $this->dispatch('success', [
                'title' => "$this->primaryName Created",
                'type' => "success",
            ]);
        }

        return redirect()->route('faqs.index');
    }

    public function render()
    {
        return view('livewire.dashboard.f-a-q.faq-create-edit')->layout('backend.app');
    }
}
