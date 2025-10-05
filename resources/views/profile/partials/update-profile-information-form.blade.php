<section>
    <header>
        <h2 class="text-2xl font-bold text-neutral-900 mb-2">
            {{ __(\'معلومات الملف الشخصي\') }}
        </h2>

        <p class="mt-1 text-sm text-neutral-600">
            {{ __(\'قم بتحديث معلومات ملفك الشخصي وعنوان بريدك الإلكتروني.\') }}
        </p>
    </header>

    <form method="post" action="{{ route(\'profile.update\') }}" class="mt-6 space-y-6">
        @csrf
        @method(\'patch\')

        <div>
            <label for="name" class="form-label">{{ __(\'الاسم\') }}</label>
            <input id="name" name="name" type="text" class="form-input" value="{{ old(\'name\', $user->name) }}" required autofocus autocomplete="name" />
            @error(\'name\')
                <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="form-label">{{ __(\'البريد الإلكتروني\') }}</label>
            <input id="email" name="email" type="email" class="form-input" value="{{ old(\'email\', $user->email) }}" required autocomplete="username" />
            @error(\'email\')
                <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-neutral-800">
                        {{ __(\'عنوان بريدك الإلكتروني غير مؤكد.\') }}

                        <button form="send-verification" class="underline text-sm text-primary-600 hover:text-primary-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            {{ __(\'انقر هنا لإعادة إرسال بريد التحقق.\') }}
                        </button>
                    </p>

                    @if (session(\'status\') === \'verification-link-sent\')
                        <p class="mt-2 font-medium text-sm text-secondary-600">
                            {{ __(\'تم إرسال رابط تحقق جديد إلى عنوان بريدك الإلكتروني.\') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">{{ __(\'حفظ\') }}</button>

            @if (session(\'status\') === \'profile-updated\')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-neutral-600"
                >{{ __(\'تم الحفظ.\') }}</p>
            @endif
        </div>
    </form>
</section>


