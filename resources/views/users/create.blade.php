<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                User / Create
            </h2>
            <a href="{{ route('users.index') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div>
                            {{-- Name --}}
                            <label for="" class="text-md font-medium">Name</label>
                            <div class="my-3">
                                <input value="{{ old('name') }}" name="name" type="text"
                                    placeholder="User name" class="border-gray-300 shadow-sm w-1/2 rounded-lg">


                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <label for="" class="text-md font-medium">Email</label>
                            <div class="my-3">
                                <input value="{{ old('email') }}" name="email" type="text"
                                    placeholder="Email" class="border-gray-300 shadow-sm w-1/2 rounded-lg">


                                @error('email')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <label for="" class="text-md font-medium">Password</label>
                            <div class="my-3">
                                <input value="{{ old('password') }}" name="password" type="password"
                                    placeholder="Password" class="border-gray-300 shadow-sm w-1/2 rounded-lg">


                                @error('password')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <label for="" class="text-md font-medium">Password</label>
                            <div class="my-3">
                                <input value="{{ old('confirm_password') }}" name="confirm_password" type="password"
                                    placeholder="Confirm Password" class="border-gray-300 shadow-sm w-1/2 rounded-lg">


                                @error('confirm_password')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Displaying the roles with certain permission --}}
                            {{-- <div class="grid grid-cols-4 mb-3">
                                @if ($roles->isNotEmpty())
                                    @foreach ($roles as $role)
                                        <div class="mt-3">
                                            <input {{ $hasRoles->contains($role->id) ? 'checked' : '' }}  type="checkbox" id="role-{{ $role->id }}" class="rounded"
                                                name="roles[]" value="{{ $role->name }}">
                                            <label for="role-{{ $role->id }}">{{ $role->name }}</label>
                                        </div>
                                    @endforeach
                                @endif
                            </div> --}}
                        </div>
                        <button type="submit"
                            class="bg-slate-700 text-sm rounded-md px-5 py-2 text-white">Create</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
