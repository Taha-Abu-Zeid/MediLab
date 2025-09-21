<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trashed Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trasheds as $index => $trashed)
                                <tr>

                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $trashed->name }}</td>
                                    <td>{{ $trashed->email }}</td>
                                    <td>

                                        <form action="{{ route('users.restore', $trashed) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-dark">restore</button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- {{ $users->links() }} --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
