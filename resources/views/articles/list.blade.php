<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Articles') }}
            </h2>
            @can('create articles')
                <a href="{{ route('articles.create') }}"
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
                        <th class="px-6 py-2 text-sm text-left">Author</th>
                        <th class="px-6 py-2 text-sm text-left">Title</th>
                        <th class="px-6 py-2 text-sm text-left">Text</th>
                        <th class="px-6 py-2 text-sm text-left" width="150">Created</th>
                        <th class="px-6 py-2 text-sm text-center" width="180">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($articles->isNotEmpty())
                        @foreach ($articles as $article)
                            <tr class="border-b">

                                <td class="px-6 py-2 text-sm text-left">{{ $loop->iteration }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $article->author }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $article->title }}</td>
                                <td class="px-6 py-2 text-sm text-left">{{ $article->text }}</td>
                                <td class="px-6 py-2 text-sm text-left">
                                    {{ \Carbon\Carbon::parse($article->created_at)->format('d M Y') }}</td>
                                <td class="px-6 py-2 text-sm text-center" width="100">
                                    {{-- Actions Buttons --}}
                                    @can('edit articles')
                                        <a title="edit" href="{{ route('articles.edit', $article->id) }}"
                                            class=" text-medium hover:text-blue-700 rounded-md px-2 py-2 text-blue-600"><i
                                                class="fa-regular fa-pen-to-square"></i></a>
                                    @endcan

                                    @can('delete articles')
                                        <a title="delete" onclick="deleteArticle({{ $article->id }})"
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
            {{ $articles->links() }}
        </div>
    </div>
    <x-slot name="script">
        <script type="text/javascript">
            function deleteArticle(id) {
                if (confirm("Are you sure you want to delete this article?")) {
                    $.ajax({
                        url: "{{ route('articles.destroy') }}",
                        type: 'delete',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            window.location.href = '{{ route('articles.index') }}';
                        }
                    })
                }
            }
        </script>
    </x-slot>
</x-app-layout>
