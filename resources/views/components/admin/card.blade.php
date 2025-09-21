@props(['blog'])

<div class="col-md-6 col-lg-4 mb-3">
    <div class="card h-100">
        <img class="card-img-top" src="{{ asset('admin') }}/assets/img/elements/2.jpg" alt="Card image cap">
        <div class="card-body">
            <h5 class="card-title">
                @if (LaravelLocalization::getCurrentLocale() == 'ar')
                    {{ $blog->title_ar }}
                @else
                    {{ $blog->title_en }}
                @endif
            </h5>
            <p class="card-text">
                @if (LaravelLocalization::getCurrentLocale() == 'ar')
                    {{ $blog->content_ar }}
                @else
                    {{ $blog->content_en }}
                @endif
            </p>
            <a href="javascript:void(0)" class="btn btn-outline-primary">Go
                somewhere</a>
        </div>
    </div>
</div>
