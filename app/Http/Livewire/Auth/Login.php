<?php

namespace App\Http\Livewire\Auth;

use App\Service\Auth\AuthService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Login extends Component
{
    public $user;
    public $password;

    public function rules()
    {
        return [
            'user' => 'required',
            'password' => 'required',
        ];
    }

    public function login()
    {
        $this->validate();
        if (AuthService::login($this->user, $this->password)) {
            session()->flash('message',  'Login Success');
            return redirect()->intended('/');
        } else {
            $this->dispatch('no_permission', message: 'You no Have Permission or Access');
            $this->reset(['user', 'password']);
        }
    }

    #[Layout('layouts.auth.app')]
    #[Title('Login')]
    public function render()
    {
        return view('livewire.auth.login');
    }
}
