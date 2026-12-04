@foreach ($posts as $post)
    <li id="post-{{ $post->id }}" class="card p-4 flex items-start justify-between gap-4">
        <div>
            <a href="{{ route('posts.show', $post) }}" class="font-semibold text-link">{{ $post->title }}</a>
            <p class="text-sm text-muted mt-1">{{ Str::limit($post->body, 140) }}</p>
            <p class="text-xs text-muted mt-1">{{ $post->author->name }} · {{ $post->created_at->diffForHumans() }}</p>
        </div>
        <a href="{{ route('posts.edit', $post) }}" ajaxify="{{ route('posts.delete-dialog', $post) }}" rel="dialog"
           class="text-sm text-link-danger shrink-0">Delete</a>
    </li>
@endforeach
