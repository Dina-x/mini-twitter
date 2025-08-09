<x-layouts.default>
<nav class="navbar rounded-box shadow-base-300/20 shadow-sm sticky top-4 z-50 border-b-2" style="background-color: #E5E9F0;">

        <div class="flex flex-1 items-center">
            <a class="link text-base-content link-neutral text-xl font-bold no-underline flex items-end" href="/">
                <span>عصفور</span>
                <span class="icon-[tabler--brand-twitter] size-8"></span>
            </a>
        </div>
        <div class="navbar-end flex items-center gap-4">
            @if(Auth::check())
                <div class="dropdown relative inline-flex [--auto-close:inside] [--offset:8] [--placement:bottom-end]">
                    <button id="dropdown-scrollable" type="button" class="dropdown-toggle flex items-center"
                        aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                        <div class="avatar">
                            <div class="size-9.5 rounded-box">
                                <img src="/storage/{{ Auth::user()->avatar }}" alt="avatar 1" />
                            </div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-open:opacity-100 hidden min-w-60" role="menu"
                        aria-orientation="vertical" aria-labelledby="dropdown-avatar">
                        <li>
                            <a class="dropdown-item" href="#">
                                <span class="icon-[tabler--user]"></span>
                                حسابي الشخصي
                            </a>
                        </li>
                        <li class="dropdown-footer gap-2">
                            <form method="post" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="btn btn-error btn-soft btn-block">
                                    <span class="icon-[tabler--logout]"></span>
                                    تسجيل خروج
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}">
                    <button class="btn btn-text btn-square">
                        <span class="icon-[tabler--login] size-6"></span>
                    </button>
                </a>
            @endif
        </div>
    </nav>

    <div class="my-8 flex-1">
        {{ $slot }}
    </div>

    <form method="post" action="{{ route('tweet.create') }}"
        class="border border-base-200 border-t-2 border-t-primary rounded-field sticky bottom-4 drop-shadow-2xl"
        style="background-color: #E5E9F0;">
        @csrf
        <input type="hidden" name="parent_tweet_id" value="{{ request()->tweet?->id }}" />

        <div class="textarea-floating">
            <textarea required class="textarea border-0 resize-none bg-[#E5E9F0]" placeholder="شارك افكارك" id="content"
                name="content"></textarea>
            <label class="textarea-floating-label" for="content">اكتب تغريدة</label>
        </div>

        <div class="p-2 pt-0 flex items-center justify-between gap-2">
            {{-- زر الإيموجي --}}
            <div class="flex gap-1">
                <button type="button" onclick="insertEmoji('😊')" class="bg-transparent border-0 shadow-none text-xl">
                    <span class="icon-[tabler--mood-smile]" style="color: #4C6781;"></span>
                </button>
                <button type="button" onclick="insertEmoji('🔥')" class="bg-transparent border-0 shadow-none text-xl">
                    <span class="icon-[tabler--flame]" style="color: #4C6781;"></span>
                </button>
                <button type="button" onclick="insertEmoji('💙')" class="bg-transparent border-0 shadow-none text-xl">
                    <span class="icon-[tabler--heart]" style="color: #4C6781;"></span>
                </button>
            </div>

            {{-- زر الإرسال --}}
            <div>
                @error('content')
                    <div>{{ $message }}</div>
                @enderror
                <button type="submit" class="btn btn-square" style="background-color: #4C6781; color: white;">
                    <span class="icon-[tabler--send]"></span>
                </button>
            </div>
        </div>
    </form>



    <script>
        function insertEmoji(emoji) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            textarea.value = text.slice(0, start) + emoji + text.slice(end);
            textarea.focus();
            textarea.selectionEnd = start + emoji.length;
        }
    </script>






</x-layouts.default>