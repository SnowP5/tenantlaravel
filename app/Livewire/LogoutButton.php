<?php

namespace App\Livewire;

use App\Livewire\Actions\Logout;
use Livewire\Component;

class LogoutButton extends Component
{
    public function logout(Logout $logout)
    {
        $logout();
        return $this->redirect(route('login'));
    }

    public function render()
    {
        return view('livewire.logout-button');
    }
}
