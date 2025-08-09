@props([
    'tweet',
])

<div class="card">
    <div class="card-body py-4 px-7">
        <p>{{ $tweet->content }}</p>
    </div>

    <div class="card-actions p-4 pt-0 flex justify-between items-center">
        <div class="flex items-center gap-2">
            {{-- زر الرد --}}
            @if (request()->routeIs('home'))
                <a 
                    href="{{ route('tweet.view', $tweet->baseTweet->id) }}" 
                    class="btn btn-text btn-square"
                >
                    <span class="icon-[tabler--message]"></span>
                </a>
            @else
                <button
                    onclick="document.querySelector(`input[name='parent_tweet_id']`).value = {{ $tweet->id }}"
                    class="btn btn-text btn-square"
                >
                    <span class="icon-[tabler--message]"></span>
                </button>
            @endif

            {{-- زر الإعجاب --}}
            <form method="POST" action="{{ route('tweet.like', $tweet->id) }}">
                @csrf
                <button type="submit" class="btn btn-text btn-square">
                    @if ($tweet->likes->contains('user_id', auth()->id()))
                        <span class="icon-[tabler--heart-filled] text-slate-500"></span>
                    @else
                        <span class="icon-[tabler--heart] text-slate-500"></span>
                    @endif

                    @if ($tweet->likes_count > 0)
                        <span>{{ $tweet->likes_count }}</span>
                    @endif
                </button>
            </form>
        </div>

        {{-- معلومات المستخدم --}}
        <a class="flex btn btn-text">
            <div>
                {{ $tweet->user->name }}
            </div>
            <div class="avatar">
                <div class="size-6 rounded-box">
                    <img src="/storage/{{ $tweet->user->avatar }}" alt="avatar" />
                </div>
            </div>
        </a>
    </div>
</div>

{{-- عرض الردود (بدون تكرار التغريدة الأصلية) --}}
@if (request()->routeIs('tweet.view'))
    <div class="ms-6 ps-2 space-y-2 border-s-2">
        @foreach ($tweet->childTweets->where('id', '!=', $tweet->id) as $childTweet)
            <x-tweet :tweet="$childTweet" />
        @endforeach
    </div>
@endif



