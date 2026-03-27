<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Member / Create
            </h2>
            <a href="{{ route('members.index') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('members.store') }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div>
                            {{-- FIRST BLOCK --}}
                            <div class=" flex gap-5">
                                <div class="w-1/2 ">
                                    {{-- Name --}}
                                    <label for="name" class="text-md font-medium">Name</label>
                                    <div class="my-3">
                                        <input value="{{ old('name') }}" id="name" name="name" type="text"
                                            placeholder="Member name"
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
                                        <input value="{{ old('email') }}" id="email" name="email" type="email"
                                            placeholder="Email" class="border-gray-300 shadow-sm w-full rounded-lg">

                                        @error('email')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            {{-- SECOND BLOCK --}}
                            <div class="flex gap-5">
                                {{-- Payment --}}
                                <div class="w-1/2">
                                    <label for="payment" class="text-md font-medium ">Payment</label>
                                    <div class="my-3">
                                        <select class="border-gray-300 shadow-sm w-full rounded-lg" id="payment" name="payment"
                                            id="">
                                            <option value="">Select</option>
                                            <option value="paid">Paid</option>
                                            <option value="due">Due</option>
                                        </select>

                                        @error('payment')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Payment --}}
                                <div class="w-1/2">
                                    <label for="payment_method" class="text-md font-medium ">Payment method</label>
                                    <div class="my-3">
                                        <select class="border-gray-300 shadow-sm w-full rounded-lg" id="payment_method" name="payment_method" id="">
                                            <option value="">None / Not Selected</option> 
                                            <option value="bank">Bank</option>
                                            <option value="cash">Cash</option>
                                        </select>

                                        @error('payment_method')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>                                
                            </div>

                            {{-- THIRD BLOCK --}}   
                            <div class="flex gap-5">
                                <div class="w-1/2">
                                    {{-- Password --}}
                                    <label for="password" class="text-md font-medium">Password</label>
                                    <div class="my-3">
                                        <input value="{{ old('password') }}" id="password" name="password" type="password"
                                            placeholder="Password" class="border-gray-300 shadow-sm w-full rounded-lg">


                                        @error('password')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Confirm Password --}}
                                <div class="w-1/2">
                                    <label for="confirm_password" class="text-md font-medium">Confirm Password</label>
                                    <div class="my-3">
                                        <input value="{{ old('confirm_password') }}" id="confirm_password" name="confirm_password"
                                            type="password" placeholder="Confirm Password"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">


                                        @error('confirm_password')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- FOURTH BLOCK --}}
                            <div class="flex gap-5">
                                {{-- Image --}}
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
