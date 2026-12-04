<li class="card p-3 text-sm">
    <span class="font-medium">{{ $comment->author->name }}</span>
    <span class="text-muted text-xs">{{ $comment->created_at->diffForHumans() }}</span>
    <p class="mt-1">{{ $comment->body }}</p>
</li>
