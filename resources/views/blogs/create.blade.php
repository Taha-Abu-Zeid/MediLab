
<x-admin-layout>
    <x-slot name="content">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="card mb-4">
                            <div class="card-body">
                                <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Upload Image</label>
                                        <input class="form-control" type="file" name="image">
                                    </div>
                                    <div>
                                        <label class="form-label">{{ __('admin.title_en') }}</label>
                                        <input type="text" class="form-control" name="title_en">
                                    </div>
                                    <div>
                                        <label class="form-label">{{ __('admin.title_ar') }}</label>
                                        <input type="text" class="form-control" name="title_ar">
                                    </div>
                                    <div>
                                        <label class="form-label">{{ __('admin.content_en') }}</label>
                                        <textarea class="form-control" name="content_en"></textarea>
                                    </div>
                                    <div>
                                        <label class="form-label">{{ __('admin.content_ar') }}</label>
                                        <textarea class="form-control" name="content_ar"></textarea>
                                    </div>
                                    <div class="py-3">
                                        <button class="btn btn-primary">{{ __('admin.save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>
