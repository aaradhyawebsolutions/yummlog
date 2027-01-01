@foreach ($images as $image)
    <div class="col-sm-6 col-lg-4" id="post-{{ $image->id }}">
        <article class="card-yl post">
            <img src="{{ asset('storage/'.$image->image_path) }}" alt="YummLog image" style="height: 300px; object-fit:contain;" loading="lazy" decoding="async">

            <div class="d-flex align-items-center gap-2 px-3 pt-3">
                @if ($image->user->profile_image)
                    <img src="{{ asset('storage/'.$image->user->profile_image) }}" alt="Profile Photo" class="home-profile-photo" loading="lazy" decoding="async">
                @else
                    <i class="bi bi-person-circle home-profile-icon"></i>
                @endif
                <p class="mb-0"><strong>{{ $image->user->display_name }}</strong> @if ($image->caption) - {{ $image->caption }} @endif</p>
            </div>

            <div class="bar">
                <div>
                    <button type="button"
                        class="ibtn like-button"
                        data-url="{{ route('images.like', $image) }}"
                        data-liked="{{ $image->is_liked ? 1 : 0 }}"
                        aria-label="Like"
                        aria-pressed="{{ $image->is_liked ? 'true' : 'false' }}">

                        <i class="like-icon bi {{ $image->is_liked ? 'bi-heart-fill text-danger' : 'bi-heart text-secondary' }}"></i>
                        <span class="likes-count">{{ $image->likes_count }}</span>
                    </button>
                    <button type="button" class="ibtn share-button" data-image-url="{{ asset('storage/'.$image->image_path) }}" data-share-url="{{ url('/') }}" aria-label="Share Image" title="Share Image"><i class="bi bi-share"></i></button>
                </div>
                <button type="button" class="ibtn rep" aria-label="Report"><i class="bi bi-flag"></i></button>
            </div>
        </article>
    </div>
@endforeach
