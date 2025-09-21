<x-admin-layout>
    <x-slot name="content">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <a href="{{ route('blogs.create') }}" class="btn btn-primary">{{ __('admin.add_blog') }}</a>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">image</th>
                                    <th scope="col">title</th>
                                    <th scope="col">content</th>
                                    <th scope="col">Added by</th>
                                    <th scope="col">Handle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blogs as $index => $blog)
                                    <tr>
                                        <th scope="row">{{ $index + 1 }}</th>
                                        <td><img src="{{ $blog->getMedia('Blogs')->first()->getUrl() }}" alt="">
                                        </td>
                                        <td>
                                            @if (LaravelLocalization::getCurrentLocale() == 'ar')
                                                {{ $blog->title_ar }}
                                            @else
                                                {{ $blog->title_en }}
                                            @endif
                                        </td>
                                        <td>
                                            @if (LaravelLocalization::getCurrentLocale() == 'ar')
                                                {{ $blog->content_ar }}
                                            @else
                                                {{ $blog->content_en }}
                                            @endif
                                        </td>
                                        <td>{{ $blog->user->name }}</td>
                                        {{-- <td>
                                            <a class="btn btn-info" href="{{ route('blogs.show', $blog) }}">Show</a>
                                            <a class="btn btn-warning" href="{{ route('blogs.edit', $blog) }}">Edit</a>
                                            <form action="{{ route('blogs.destroy', $blog) }}" method="post"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </td> --}}
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>
