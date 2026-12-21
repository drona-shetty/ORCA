@foreach ($users as $user)
    <?php $author_meta = $user->meta; ?>

    <div class="col-12 col-md-6 col-lg-4 author-item"
        id="author-{{ $user->id }}">

        <a href="{{ url('author/' . $author_meta->slug) }}"
            class="author-directory-card">

            <div class="author-avatar">
                <img
                    src="{{ orcaImage('images/author/' . $author_meta->avatar, 'thumbnail') }}"
                    alt="Portrait of {{ $user->name }} – ORCA Contributor"
                    class="author-avatar-image" />
            </div>

            <div class="author-information">
                <h3 class="author-name">
                    {{ $user->name }}
                </h3>
            </div>

            <div class="author-arrow">
                <i class="fas fa-plus"></i>
            </div>

        </a>

    </div>
@endforeach
