<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class Users extends Component
{
    public $title = 'User Page';

    public function createUser()
    {
        User::create([
            'name' => 'New User',
            'email' => '2newEmail@gmail.com',
            'password' => bcrypt('password123'),
        ]);
    }

    public function render()
    {
        return view('livewire.users', [
            'users' => User::all()
        ]);
    }
}
