@props(['chirp'])

<div class="card bg-base-100 shadow">
    <div class="card-body">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <div class="font-semibold">{{ $chirp->user->name ?? 'Anonymous' }}</div>
                <div class="mt-1">{{ $chirp->message }}</div>
                <div class="text-sm text-gray-500 mt-2">
                    {{ $chirp->created_at->diffForHumans() }}
                </div>
            </div>
        </div>
    </div>
</div>
