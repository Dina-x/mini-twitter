<x-layouts.auth>

    <form method="Post" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <div class="max-w-sm input-floating">
            <input type="file" required accept="image/*"class="input" id="avatar" name="avatar" />
            <label class="input-floating-label" for="avatar">صورة الحساب </label>
            @error('avatar')
                <div class="text-error helper-text ps-3 mb-2">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <x-input id="name" minlength="3" label="اسم المستخدم" icon="icon-[tabler--user]" />
        <x-input id="email" label="البريد الاكتروني " icon="icon-[tabler--mail]" type="email" />
        <x-input id="password" minlength="8" label="كلمة المرور  " icon="icon-[tabler--lock]" type="password" />
        <x-input id="password_confirmation" minlength="8" label="تاكيد كلمة المرور" icon="icon-[tabler--lock-check]"
            type="password" />


        @if($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>

                    </li>
                @endforeach
            </ul>
        @endif
        <button type="submit" class="btn btn-primary w-full mt-7">تسجيل الحساب </button>
        <span>
            عندك حساب؟
            <a href="/login" class="link link-animated"> سجل دخولك.</a>
        </span>
        </div>
    </form>
</x-layouts.auth>