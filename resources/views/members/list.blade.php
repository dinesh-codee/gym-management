<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Membership') }}
            </h2>
            @can('create members')
            <a href="{{ route('members.create') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Create</a>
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
                        <th class="px-6 py-2 text-sm text-left">Email</th>
                        <th class="px-6 py-2 text-sm text-left">Payment</th>
                        <th class="px-6 py-2 text-sm text-left">Payment Method</th>
                        <th class="px-6 py-2 text-sm text-left" width="150">Created</th>
                        <th class="px-6 py-2 text-sm text-center" width="180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($members->isNotEmpty())
                        @foreach ($members as $member)
                            <tr class="border-b">
                                <td class="px-6 py-2 text-sm text-left">{{ $loop->iteration }}</td>
                                <td class="px-6 py-2 text-sm text-left">
                                    @if ($member->image)
                                        <img src="{{ asset('storage/members/' . $member->image) }}" alt="Member Image"
                                            style="width: 50px; height: 50px; border-radius: 50%;">
                                    @else
                                        <img src="{{ asset('images/default-user.png') }}" alt="Default"
                                            style="width: 50px; height: 50px;">
                                    @endif
                                </td>
                                <td class="px-6 py-2 text-sm text-left">{{ $member->name }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $member->email }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $member->payment }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $member->payment_method }}</td>
                                <td class="px-6 py-2 text-sm text-left">
                                    {{ \Carbon\Carbon::parse($member->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-2 text-sm text-center" width="100">
                                    {{-- Actions Buttons --}}

                                    @can('edit members')
                                    <a title="edit" href="{{ route('members.edit', $member->id) }}"
                                        class=" text-medium hover:text-blue-700 rounded-md px-2 py-2 text-blue-600">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    @endcan

                                    @can('delete members')
                                        <a title="delete" onclick="deleteMember({{ $member->id }})"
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
            {{ $members->links() }}
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteMember(id) {
                if (confirm("Are you sure you want to delete this permission?")) {
                    $.ajax({
                        url: "{{ route('members.destroy') }}",
                        type: 'delete',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = '{{ route('members.index') }}';
                        }
                    })
                }
            }
        </script>
    </x-slot>
</x-app-layout>
