<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Contacts-Us / Edit
            </h2>
            <a href="{{ route('contact-us.index') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('contact-us.update', $contact->id) }}" enctype="multipart/form-data"
                        method="POST">
                        @csrf
                        @method('PATCH')
                        <div>
                            {{-- FIRST BLOCK --}}
                            <div class=" flex gap-5">
                                <div class="w-1/2 ">
                                    {{-- Name --}}
                                    <label for="name" class="text-md font-medium">Name</label>
                                    <div class="my-3">
                                        <input value="{{ old('name', $contact->name) }}" id="name" name="name"
                                            type="text" placeholder="Name"
                                            class="border-gray-300 shadow-sm rounded-lg w-full ">

                                        @error('name')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="w-1/2">
                                    {{-- Email --}}
                                    <label for="email" class="text-md font-medium">Email</label>
                                    <div class="my-3">
                                        <input value="{{ old('email', $contact->email) }}" id="email" name="email"
                                            type="email" placeholder="Email"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">

                                        @error('email')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            {{-- SECOND BLOCK --}}
                            <div class="flex gap-5">
                                {{-- Message --}}
                                <div class="w-1/2">
                                    <label for="message" class="text-md font-medium">Message</label>
                                    <div class="my-3">
                                        <div class="mb-3">
                                            <textarea class="form-control rounded-3 w-full rounded-lg" id="message" name="message" rows="5"
                                                placeholder="Enter message" style="resize: none;">{{ old('message', $contact->message) }}</textarea>
                                        </div>

                                        @error('payment')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end mt-1">
                            <button type="submit"
                                class="bg-slate-700 text-sm rounded-md px-5 py-2 text-white">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
