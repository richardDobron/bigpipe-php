<li id="line-{{ $line->id }}" class="card p-3 flex items-center justify-between">
    <span>{{ $line->product->name }} × {{ $line->quantity }}</span>
    <span class="flex items-center gap-4">
        <span class="text-sm text-muted">${{ number_format($line->total(), 2) }}</span>
        <a href="{{ route('cart.show') }}" ajaxify="{{ route('cart.remove', $line) }}" rel="async-post"
           class="text-sm text-link-danger">Remove</a>
    </span>
</li>
