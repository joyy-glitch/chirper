@props(['chirp'])

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <div class="flex items-start gap-3">
            <div class="avatar">
                <div class="w-12 rounded-full">
                    @if ($chirp->user)
                        <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}" />
                    @else
                        <img src="https://ui-avatars.com/api/?name=Anonymous" />
                    @endif
                </div>
            </div>

            <div class="flex-1">
                <div class="font-semibold">
                    {{ $chirp->user ? $chirp->user->name : 'Anonymous' }}
                </div>

                <div class="text-sm text-gray-500">
                    {{ $chirp->created_at->diffForHumans() }}
                </div>

                <p class="mt-3">{{ $chirp->message }}</p>
            </div>
        </div>
    </div>
</div>