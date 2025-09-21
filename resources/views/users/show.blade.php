<x-admin-layout>
    <x-slot name="content">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="name" value="{{ $user->name }}" disabled>

                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control" name="email" value="{{ $user->email }}"
                                disabled>
                        </div>

                        <div>
                            <div class=row>
                                @forelse ($user->blogs as $blog)
                                    <x-admin.card :blog=$blog />
                                @empty
                                    <div class="col-md-12 col-xl-12">
                                        <div class="card bg-secondary text-white mb-3">
                                            <div class="card-header">{{ __('admin.blogs') }}</div>
                                            <div class="card-body">
                                                <p class="card-text">{{ __('admin.Not_Found') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse



                            </div>
                        </div>

                        <a href="{{ route('users.index') }}" class="btn btn-dark">back</a>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>
