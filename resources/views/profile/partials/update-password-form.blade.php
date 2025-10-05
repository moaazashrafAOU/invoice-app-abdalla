<section>
    <header>
        <h2 class="text-2xl font-bold text-neutral-900 mb-2">
            {{ __(\'تحديث كلمة المرور\') }}
        </h2>

        <p class="mt-1 text-sm text-neutral-600">
            {{ __(\'تأكد من أن حسابك يستخدم كلمة مرور طويلة وعشوائية للبقاء آمنًا.\') }}
        </p>
    </header>

    <form method="post" action="{{ route(\'password.update\') }}" class="mt-6 space-y-6">
        @csrf
        @method(\'put\')

        <div>
            <label for="current_password" class="form-label">{{ __(\'كلمة المرور الحالية\') }}</label>
            <input id="current_password" name="current_password" type="password" class="form-input" autocomplete="current-password" />
            @error(\'current_password\', \'updatePassword\')
                <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label">{{ __(\'كلمة المرور الجديدة\') }}</label>
            <input id="password" name="password" type="password" class="form-input" autocomplete="new-password" />
            @error(\'password\', \'updatePassword\')
                <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">{{ __(\'تأكيد كلمة المرور\') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" />
            @error(\'password_confirmation\', \'updatePassword\')
                <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">{{ __(\'حفظ\') }}</button>

            @if (session(\'status\') === \'password-updated\')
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


