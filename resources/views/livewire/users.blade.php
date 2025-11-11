<div class = "w-1/2 mx-auto mt-10">

    <h1 class="text-3xl font-semibold">{{$title}}</h1>

    @if (session('sucsess'))
        <div class="p-4 mb-4 text-sm text-green-800 mt-10 rounded-lg bg-green-50 " role="alert">
            {{ session('sucsess') }}
        </div>
    @endif

    <p class="text-center mt">User Count {{count($users)}}</p>

    
    <hr class="my-4 border-gray-300">

    <form action="save">
        <label for="name">Name</label>
        <input wire:model="name" type="text" id="name" class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-4" placeholder="Enter name">
        @error('name')
            <p class="mt-1 text-xm text-red-600 dark:text-red-500"><span class="font-medium">{{$message}}</p>
        @enderror    
        
        <label for="email">Email</label>
        <input wire:model="email" type="text" id="email" class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-4" placeholder="Enter Email">
        @error('email')
            <p class="mt-1 text-xm text-red-600 dark:text-red-500"><span class="font-medium">{{$message}}</p>
        @enderror 

        <label for="password">password</label>
        <input wire:model="password" type="password" id="password" class="border border-gray-300 rounded-lg px-3 py-2 w-full mb-4" placeholder="Enter Password">
        @error('password')
            <p class="mt-1 text-xm text-red-600 dark:text-red-500"><span class="font-medium">{{$message}}</p>
        @enderror 
        
        <button wire:click ="createUser" type="button" class="text-white bg-blue-500 hover:bg-blue-800 font-medium rounded-lg text-xl px-5 py-2.5 my-2 cursor-pointer">
            Add User
        </button>
    </form>
    <ul>
        @foreach($users as $user)
            <li class="my-2 p-2 border border-gray-300 rounded-lg">
                <h2 class="text-xl font-semibold">{{$user['name']}}</h2>
                <p class="text-gray-600">{{$user['email']}}</p>
            </li>
        @endforeach
    </ul>

    
</div>
