<?php

namespace App\Livewire\Dashboard\Settings;


use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class ProfileSetting extends Component
{
    use WithFileUploads;
    public $primaryName = 'Setting Profile', $primaryKeyLowercase = 'setting profile', $primaryKeyPlural = 'Setting Profiles', $action = 'edit';
    public $avatar, $name, $email, $oldAvatar,$password,$old_password,$password_confirmation;

    public function render()
    {
        $data = auth()->user();
        if ($data) {
            $this->name = $data->name;
            $this->email = $data->email;
            $this->oldAvatar = $data->avatar;
        } else {
            $this->name = '';
            $this->email = '';
            $this->oldAvatar = '';
        }
        return view('livewire.dashboard.settings.profile-setting')->layout('backend.app');
    }

    public function save()
    {

        $user = auth()->user();
        $this->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,'.$user->id,
            'avatar' => 'nullable|image',
        ]);

        $image = null;
        $imagePath = public_path($this->oldAvatar);
        if (!empty($this->avatar)) {
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Store new image
            $image = $this->avatar->store('dashboard/user', 'public');
        } else {
            $image = $this->oldAvatar;
        }

        $user->name = $this->name;
        $user->email = $this->email;
        $user->avatar = $image;
        $user->save();

        $this->dispatch('success', [
            'title' => 'User Data Updated',
            'type' => "success",
        ]);
    }



    public function updatePassword(){
         $this->validate( [
            'old_password' => 'required',
            'password'     => 'required|confirmed|min:8',
        ]);


        // dd($this->password,$this->password_confirmation);

         $user = Auth::user();
            if (Hash::check($this->old_password, $user->password)) {
                $user->password = Hash::make($this->password);
                $user->save();
                $this->dispatch('success', [
                    'title' => 'Password updated successfully',
                    'type' => "success",
                ]);
            } else {
                $this->dispatch('success', [
                    'title' => 'Password incorrect',
                    'type' => "error",
                ]);
            }
    }
}
