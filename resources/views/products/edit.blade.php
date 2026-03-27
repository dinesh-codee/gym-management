<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Products / Edit
            </h2>
            <a href="{{ route('products.index') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div>
                            <div class="flex gap-5">
                                <div class="w-1/2">
                                    <label for="" class="text-md font-medium">Name</label>
                                    <div class="my-3">
                                        <input value="{{ old('name', $product->name) }}" name="name" type="text"
                                            placeholder="Product name"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">
                                        @error('name')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="w-1/2">
                                    <label for="" class="text-md font-medium">Image</label>
                                    @if ($product->image)
                                        <div class="my-3">
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/products/' . $product->image) }}"
                                                    alt="Product Image" class="h-20 w-20 object-cover rounded border">
                                            </div>
                                            <input type="file" id="image" name="image"
                                                class="w-full border border-gray-300 rounded-lg shadow-sm px-3 py-2">
                                            @error('image')
                                                <p class="text-red-400 font-medium">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex gap-5">
                                <div class="w-1/2">
                                    <label for="" class="text-md font-medium">Price</label>
                                    <div class="my-3">
                                        <input value="{{ old('price', $product->price) }}" name="price" type="text"
                                            placeholder="Enter price"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">
                                        @error('price')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="w-1/2">
                                    <label for="" class="text-md font-medium">Stock</label>
                                    <div class="my-3">
                                        <input value="{{ old('quantity', $product->quantity) }}" name="quantity"
                                            type="text" placeholder="Enter quantity"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">
                                        @error('quantity')
                                            <p class="text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-5">
                                <div class="w-1/2">
                                    <label for="status" class="text-md font-medium">Status</label>
                                    <div class="my-3">
                                        <select name="status" id="status"
                                            class="border-gray-300 shadow-sm w-full rounded-lg">

                                            <option value="1"
                                                {{ old('status', $product->status) == 1 ? 'selected' : '' }}>
                                                Active
                                            </option>

                                            <option value="0"
                                                {{ old('status', $product->status) == 0 ? 'selected' : '' }}>
                                                Inactive
                                            </option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end w-full">
                            <button type="submit" class="bg-slate-700 text-sm rounded-md px-5 py-2 text-white">Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
