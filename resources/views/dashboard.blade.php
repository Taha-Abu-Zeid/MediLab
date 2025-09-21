<x-admin-layout>
    <x-slot name="content">
        <div class="row">
            <div class="col-lg-12 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Hi {{ Auth::user()->name }}! 🎉</h5>
                                <p class="mb-4">
                                    You have done <span class="fw-bold">72%</span> more sales today.
                                    Check your new badge in
                                    your profile.
                                </p>

                                <a href="javascript:;" class="btn btn-sm btn-outline-primary">View
                                    Badges</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-4 col-md-12 col-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{asset('admin')}}/assets/img/icons/unicons/wallet-info.png" alt="Credit Card"
                                    class="rounded">
                            </div>
                        
                        </div>
                        <span>{{__('admin.users')}}</span>
                        <h3 class="card-title text-nowrap mb-1">{{ $countUser }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{asset('admin')}}/assets/img/icons/unicons/wallet-info.png" alt="Credit Card"
                                    class="rounded">
                            </div>
                        
                        </div>
                        <span>{{__('admin.blogs')}}</span>
                        <h3 class="card-title text-nowrap mb-1">{{ $countBlog }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>
