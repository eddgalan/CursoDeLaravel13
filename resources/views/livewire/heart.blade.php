<div>
    @auth
        <div>
            <a wire:click="toggle" class="cursor-pointer">
                @if ($model->isHearted())
                    <span class="text-red-600">&hearts;</span>
                @else
                    <span class="text-gray-600">&hearts;</span>
                @endif
            </a>
        </div>
    @endauth
</div>
