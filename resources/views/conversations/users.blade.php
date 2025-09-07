<div class="col-md-3">
    <div class="list-group">
        @foreach ($users as $user)
        <a href="{{ route('conversations.show', ['user' => $user->id]) }}" class="list-group-item d-flex justify-content-between align-items-center">
            {{ $user->name }} 
            @if($user->unread > 0)
            <span class="badge badge-pill badge-primary">
                {{ $user->unread }}
            </span>
            @endif
        </a>
        @endforeach
    </div>
</div>