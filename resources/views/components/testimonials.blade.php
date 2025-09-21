<div class="swiper-wrapper">
  @foreach($testimonials as $testimonial)
    <div class="swiper-slide">
      <div class="testimonial-item">
        <div class="d-flex">
          <img src="{{ asset('storage/'.$testimonial->image) }}" class="testimonial-img flex-shrink-0" alt="">
          <div>
            <h3>{{ $testimonial->name }}</h3>
            <h4>{{ $testimonial->position }}</h4>
            <div class="stars">
              @for ($i = 0; $i < $testimonial->rating; $i++)
                <i class="bi bi-star-fill"></i>
              @endfor
            </div>
          </div>
        </div>
        <p>
          <i class="bi bi-quote quote-icon-left"></i>
          <span>{{ $testimonial->message }}</span>
          <i class="bi bi-quote quote-icon-right"></i>
        </p>
      </div>
    </div>
  @endforeach
</div>
