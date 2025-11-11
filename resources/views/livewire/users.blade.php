<div class = "w-1/2 mx-auto mt-10">

    <h1 class="text-3xl font-semibold">{{$title}}</h1>
    <p>User Count {{count($users)}}</p>
    <button wire:click ="createUser" type="button" class="text-white bg-blue-500 hover:bg-blue-800 font-medium rounded-lg text-xl px-5 py-2.5 my-2 cursor-pointer">
        Add User
    </button>
    <hr class="my-4 border-gray-300">
    <ul>
        @foreach($users as $user)
            <li class="my-2 p-2 border border-gray-300 rounded-lg">
                <h2 class="text-xl font-semibold">{{$user['name']}}</h2>
                <p class="text-gray-600">{{$user['email']}}</p>
            </li>
        @endforeach
    </ul>
</div>
