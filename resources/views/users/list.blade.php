<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users') }}
            </h2>
            @can('create users')
                <a href="{{ route('users.create') }}" class="bg-blue-600 text-sm rounded-md px-5 py-2 text-white">Create</a>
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
                        <th class="px-6 py-2 text-sm text-left">Name</th>
                        <th class="px-6 py-2 text-sm text-left">Email</th>
                        <th class="px-6 py-2 text-sm text-left">Role</th>
                        <th class="px-6 py-2 text-sm text-left" width="150">Created</th>
                        <th class="px-6 py-2 text-sm text-center" width="180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($users->isNotEmpty())
                        @foreach ($users as $user)
                            <tr class="border-b">

                                <td class="px-6 py-2 text-sm text-left">{{ $loop->iteration }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $user->name }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $user->email }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $user->roles->pluck('name')->implode(', ') }}
                                </td>
                                <td class="px-6 py-2 text-sm text-left">
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-2 text-sm text-center" width="100">
                                    {{-- Actions Buttons {{ route('roles.edit', $role->id ) }} --}}
                                    @can('edit users')
                                        <a title="edit" href="{{ route('users.edit', $user->id) }}"
                                            class=" text-medium hover:text-blue-700 rounded-md px-2 py-2 text-blue-600"><i
                                                class="fa-regular fa-pen-to-square"></i></a>
                                    @endcan

                                    @can('delete users')
                                        <a title="delete" onclick="deleteUser({{ $user->id }})"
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
            {{ $users->links() }}
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteUser(id) {
                if (confirm("Are you sure you want to delete this user?")) {
                    $.ajax({
                        url: "{{ route('users.destroy') }}",
                        type: 'delete',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = '{{ route('users.index') }}';
                        }
                    });
                }
            }
        </script>
    </x-slot>
</x-app-layout>
