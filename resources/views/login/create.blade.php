<x-layouts.auth>

    <form method="Post"class="space-y-3 ">
        @csrf

        <x-input id="email" label="البريد الاكتروني " icon="icon-[tabler--mail]" type="email" />
        <x-input id="password" minlength="8" label="كلمة المرور  " icon="icon-[tabler--lock]" type="password" />


        <div>
            <button class="btn btn-primary w-full mt-3">تسجيل الدخول </button>
            <span>
                ما عندك حساب؟
                <a href="/register" class="link link-animated"> سجل حساب.</a>
            </span>
        </div>
</form>
</x-layouts.auth>