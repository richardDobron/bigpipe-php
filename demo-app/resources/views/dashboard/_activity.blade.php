<ul class="space-y-2 text-sm">
    @forelse ($comments as $comment)
        <li>
            <span class="font-medium">{{ $comment->author->name }}</span> on
            <a href="{{ route('posts.show', $comment->post) }}" class="text-link">{{ Str::limit($comment->post->title, 40) }}</a>
            <p class="text-muted">{{ Str::limit($comment->body, 80) }}</p>
        </li>
    @empty
        <li class="text-muted">No comments yet.</li>
    @endforelse
</ul>
