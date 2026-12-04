@forelse ($items as $item)
    <li class="card p-3 text-sm">
        {{ $item->title }} <span class="text-muted text-xs">{{ $item->created_at->diffForHumans() }}</span>
    </li>
@empty
    <li class="text-muted text-sm">Nothing new.</li>
@endforelse
