<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Trainer / Create
            </h2>
            {{-- <a href="{{ route('members.index') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Back</a> --}}
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('trainers.store') }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div>
                            {{-- FIRST BLOCK --}}
                            <div class=" flex gap-5">
                                <div class="w-1/2 ">
                                    {{-- Name --}}
                                    <label for="name" class="text-md font-medium">Name</label>
                                    <div class="my-3">
                                        <input value="{{ old('name') }}" id="name" name="name" type="text"
                                            placeholder="Trainer's name"
                                            class="border-gray-300 shadow-sm rounded-lg w-full ">

                                        @error('name')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="w-1/2 ">
                                    {{-- Email --}}
                                    <label for="email" class="text-md font-medium">Email</label>
                                    <div class="my-3">
                                        <input value="{{ old('email') }}" id="email" name="email" type="email"
                                            placeholder="Enter email"
                                            class="border-gray-300 shadow-sm rounded-lg w-full ">

                                        @error('email')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            {{-- SECOND BLOCK --}}
                            <div class="flex gap-5">
                                {{-- Phone --}}
                                <div class="w-1/2">
                                    <label for="phone" class="text-md font-medium ">Phone</label>
                                    <div class="my-3">
                                        <input value="{{ old('phone') }}" id="phone" name="phone" type="number"
                                            placeholder="Phone" class="border-gray-300 shadow-sm w-full rounded-lg"
                                            type="text">

                                        @error('phone')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Address --}}
                                <div class="w-1/2">
                                    <label for="address" class="text-md font-medium ">Address</label>
                                    <div class="my-3">
                                        <input type="text" value="{{ old('address') }}" id="address" name="address"
                                            type="address" placeholder="Address"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">

                                        @error('address')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- THIRD BLOCK --}}
                            <div class="flex gap-5">
                                <div class="w-1/2">
                                    {{-- Experience --}}
                                    <label for="experience" class="text-md font-medium">Experience</label>
                                    <div class="my-3">
                                        <input value="{{ old('experience') }}" id="experience" name="experience"
                                            type="text" placeholder="Work Experience (Year's)"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">

                                        @error('experience')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>



                                <div class="w-1/2">
                                    {{-- Status --}}
                                    <label for="status" class="text-md font-medium">Status</label>
                                    <div class="my-3">
                                        <select name="status" id="status"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">
                                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>

                                        @error('status')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                               
                            </div>

                            <div class="flex gap-5">
                                 {{-- Profile Image --}}
                                <div class="w-1/2">
                                    <label for="image" class="text-md font-medium ">Image</label>
                                    <div class="my-3">
                                        <input type="file" id="image" name="image"
                                            class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2">
                                        @error('image')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end mt-1">
                            <button type="submit"
                                class="bg-slate-700 text-sm rounded-md px-5 py-2 text-white">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
