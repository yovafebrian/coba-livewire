<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Users extends Component
{
    public $title = 'User Page';

    #[Validate('required|string|min:3')]
    public $name = '';

    #[Validate('required|string|email:dns|unique:users,email')]
    public $email = '';

     #[Validate('required|string|min:8')]
    public $password = '';
   

    public function createUser()
    {
        // $validated = $this->validate([
        //     'name' => 'required|string|min:3',
        //     'email' => 'required|email:dns|unique:users,email',
        //     'password' => 'required|string|min:8',
        // ]);

        $this->validate();
        
        User::create([
            'name' => $this->name,
            'email' => $this->email, 
            'password' => Hash::make ($this->password),
        ]);

        $this->reset(['name', 'email', 'password']);

        session()->flash('sucsess', 'User created successfully.');
    }
    

    public function render()
    {
        return view('livewire.users', [
            'users' => User::all()
        ]);
    }
}
