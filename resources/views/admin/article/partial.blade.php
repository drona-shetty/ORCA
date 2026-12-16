<table class="table table-responsive align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>
                Title
            </th>
            <th>
                Author
            </th>
            <th>Views</th>
            <th>Downloads</th>
            <th>Category</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $count = $articles->firstItem(); ?>
        @foreach ($articles as $article)
            @php
                $author = $article->authors->first();
                $author_meta = $author ? $author->meta : null;
                $category = $article->articleCategory;
            @endphp
            <tr>
                <th><?= $count ?></th>
                <td> {{ $article->title }} </td>
                <td>
                    <img width="40" height="40" class="rounded-circle"
                        src="{{ asset('images/author/' . ($author_meta ? $author_meta->avatar : 'default.png')) }}" alt="">
                    {{ $author ? $author->name : '—' }}
                </td>
                <td>{{ $article->views }}</td>
                <td>{{ $article->downloads }}</td>
                <td>
                    {{ $category ? $category->category : '—' }}
                </td>
                <td>
                    <span class="badge rounded-pill text-bg-info text-white">{{ $article->status }}</span>
                </td>
                <td>
                    <?= date_format(date_create($article->created_at), 'd M, Y') ?>
                </td>
                <td>
                    @if ($article->status == 'approved')
                        <a href="{{ $article->frontend_url }}"
                            class="btn btn-primary rounded-pill btn-sm" target="_blank">View</a>
                    @else
                        <a href="{{ url('/article') }}/{{ $article->id }}/{{ $article->slug }}"
                            class="btn btn-primary rounded-pill btn-sm" target="_blank">Preview</a>
                    @endif
                    <a href="{{ url('yn-admin/articles') }}/{{ $article->id }}/edit"
                        class="btn btn-primary rounded-pill btn-sm">Edit</a>
                    @if ($article->status !== 'approved')
                        <form method="POST" action="{{ url('yn-admin/approved') }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ $article->id }}">
                            <button type="submit" class="btn btn-success rounded-pill btn-sm">Approve</button>
                        </form>
                    @endif
                    <button data-bs-toggle="modal" data-url="{{ url('yn-admin/articles/' . $article['id']) }}"
                        data-bs-target="#article_delete_modal"
                        class="btn btn-danger rounded-pill btn-sm">Delete</button>
                </td>
            </tr>
            <?php $count++; ?>
        @endforeach
    </tbody>
</table>
{{ $articles->links() }}
