<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>
            @can('create members')
                <a href="{{ route('products.create') }}"
                    class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Create</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Message for success/error --}}
            <x-message></x-message>

            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="border-b">
                        <th class="px-6 py-2 text-sm text-left" width="60">#</th>
                        <th class="px-6 py-2 text-sm text-left">Image</th>
                        <th class="px-6 py-2 text-sm text-left">Name</th>
                        <th class="px-6 py-2 text-sm text-left">Price</th>
                        <th class="px-6 py-2 text-sm text-left">Stock</th>
                        <th class="px-6 py-2 text-sm text-left">Status</th>
                        <th class="px-6 py-2 text-sm text-left" width="150">Created</th>
                        <th class="px-6 py-2 text-sm text-center" width="180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($products->isNotEmpty())
                        @foreach ($products as $product)
                            <tr class="border-b">
                                <td class="px-6 py-2 text-sm text-left">{{ $loop->iteration }}</td>
                                <td class="px-6 py-2 text-sm text-left">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/products/' . $product->image) }}"
                                            alt="product Image" style="width: 50px; height: 50px; border-radius: 50%;">
                                    @else
                                        <img src="{{ asset('images/default-user.png') }}" alt="Default"
                                            style="width: 50px; height: 50px;">
                                    @endif
                                </td>
                                <td class="px-6 py-2 text-sm text-left">{{ $product->name }}</td>
                                {{-- <td class="px-6 py-2 text-sm text-left">{{ $product->name }}</td> --}}
                                <td class="px-6 py-2 text-sm text-left">{{ $product->price }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $product->quantity }}</td>
                                <td class="px-6 py-2 text-sm text-left">
                                    <button
                                        class="status-btn px-3 py-1 rounded-full text-white font-semibold transition-colors duration-150"
                                        data-id="{{ $product->id }}"
                                        style="background-color: {{ $product->status ? '#16a34a' : '#ff0000' }}">
                                        {{ $product->status ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-6 py-2 text-sm text-left">
                                    {{ \Carbon\Carbon::parse($product->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-2 text-sm text-center" width="100">
                                    {{-- Actions Buttons --}}
                                    @can('edit products')
                                    <a title="edit" href="{{ route('products.edit', $product->id) }}"
                                        class=" text-medium hover:text-blue-700 rounded-md px-2 py-2 text-blue-600">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    @endcan

                                    @can('delete products')
                                    <a title="delete" onclick="deleteProduct({{ $product->id }})"
                                        href="javascript:void(0);"
                                        class="text-medium rounded-md px-2 py-2 text-red-600 hover:text-red-700"><i
                                            class="fa-regular fa-trash-can"></i></a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <div class="mb-2"></div>
            {{ $products->links() }}
        </div>
    </div>
    <script>
        document.querySelectorAll('.status-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const newStatus = this.textContent === 'Active' ? 0 : 1;

                fetch(`/products/${id}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status: newStatus
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update button text and color
                            this.textContent = newStatus ? 'Active' : 'Inactive';
                            this.style.backgroundColor = newStatus ? '#16a34a' : '#ff0000';
                        }
                    })
                    .catch(error => console.error('Error updating status:', error));
            });
        });
    </script>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteProduct(id) {
                if (confirm("Are you sure you want to delete this product?")) {
                    $.ajax({
                        url: "{{ route('products.destroy') }}",
                        type: 'delete',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = '{{ route('products.index') }}';
                        }
                    })
                }
            }
        </script>
    </x-slot>
</x-app-layout>
