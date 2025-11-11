<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $title ?? 'Users' }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                Total users: <span class="font-medium">{{ count($users ?? []) }}</span>
            </p>
        </div>
    </div>

    @if (session('sucsess'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">
            {{ session('sucsess') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form card -->
        <div class="lg:col-span-1 bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Add New User</h2>

            <form wire:submit.prevent="createUser" class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input wire:model="name" id="name" type="text" placeholder="Enter name"
                        class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input wire:model="email" id="email" type="email" placeholder="Enter email"
                        class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input wire:model="password" id="password" type="password" placeholder="Enter password"
                        class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                    @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for = "profile-picture" class="block text-sm font-medium text-gray-700 mb-2">Profile Picture </label>
                    <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-200 px-6 py-8">
                        <div class="text-center">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="mx-auto h-12 w-12 text-gray-400">
                                <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd"/>
                            </svg>

                            <div class="mt-4 flex items-center justify-center text-sm text-gray-500">
                                <label for="avatar" class="relative cursor-pointer rounded-md bg-white font-medium text-indigo-600 hover:text-indigo-500">
                                    <span>Upload a file</span>
                                    <input wire:model="avatar" id="avatar" type="file" name="avatar" class="sr-only" accept="image/png, image/jpg" />
                                    
                                </label>
                                <p class="pl-2">or drag and drop</p>
                            </div>
                            <p class="mt-2 text-xs text-gray-400">PNG, JPG up to 5MB</p>
                        </div>
                    </div>
                    @error('avatar') <p class="text-xs text-red-600 mt-1">{{$message}}</p> @enderror
                </div>
                
                <div class="mt-2 relative inline-block">
                        <!-- Loading spinner while the file is uploading / temporaryUrl is being generated -->
                        <div wire:loading wire:target="avatar"
                             class="absolute inset-0 flex items-center justify-center bg-white/60 rounded-full"
                             style="width:96px;height:96px;">
                            <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </div>

                        <!-- show preview only when available and hide during loading -->
                        @if ($avatar)
                            <img wire:loading.remove wire:target="avatar"
                                 src="{{ $avatar->temporaryUrl() }}"
                                 alt="avatar preview"
                                 class="mt-2 h-24 w-24 rounded-full object-cover border border-gray-200" />
                        @else
                            <div class="mt-2 h-24@if ($avatar)
                <div class="flex items-center justify-center w-56 h-56 border-gray-200 rounded-lg bg-gray-50 ">
                    <div role="status">
                        <svg aria-hidden="true" class="w-8 h-8 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/><path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/></svg>
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                @endif

                @if ($avatar)
                    <div class="mt-4 ">
                        <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                        <img src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview" class="h-24 w-24 rounded-full object-cover border border-gray-200" />
                    </div>
                @endif  w-24 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 border border-gray-200">
                                <span class="font-semibold">No Image</span>
                            </div>
                        @endif
                    </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Add User
                    </button>
                </div>
            </form>
        </div>

        <!-- Users list -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white shadow-sm rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-800">Users</h3>
                    <p class="text-sm text-gray-500">{{ count($users ?? []) }} result(s)</p>
                </div>

                <ul class="space-y-3">
                    @forelse($users ?? [] as $user)
                        <li class="flex items-center gap-4 p-3 rounded-md border border-gray-100 hover:shadow">
                            @if (!empty($user->avatar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($user->avatar) }}"
                                     alt="{{ $user->name }}"
                                     class="h-12 w-12 rounded-full object-cover">
                            @else
                                <div class="flex-shrink-0 h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif

                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-md font-semibold text-gray-800">{{ $user->name ?? 'N/A' }}</h4>
                                    <span class="text-xs text-gray-500">{{ optional($user->created_at)->format('Y-m-d') ?? '' }}</span>
                                </div>
                                <p class="text-sm text-gray-600">{{ $user->email ?? '' }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="p-4 text-center text-gray-500">No users found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
