<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-bold text-neutral-900 mb-2">
            {{ __(\'حذف الحساب\') }}
        </h2>

        <p class="mt-1 text-sm text-neutral-600">
            {{ __(\'بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته بشكل دائم. قبل حذف حسابك، يرجى تنزيل أي بيانات أو معلومات ترغب في الاحتفاظ بها.\') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch(\'open-modal\', \'confirm-user-deletion\')"
        class="btn-error"
    >{{ __(\'حذف الحساب\') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route(\'profile.destroy\') }}" class="p-6">
            @csrf
            @method(\'delete\')

            <h2 class="text-lg font-medium text-neutral-900">
                {{ __(\'هل أنت متأكد أنك تريد حذف حسابك؟\') }}
            </h2>

            <p class="mt-1 text-sm text-neutral-600">
                {{ __(\'بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته بشكل دائم. يرجى إدخال كلمة المرور الخاصة بك لتأكيد رغبتك في حذف حسابك بشكل دائم.\') }}
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __(\'كلمة المرور\') }}</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-input mt-1 block w-3/4"
                    placeholder="{{ __(\'كلمة المرور\') }}"
                />

                @error(\'password\', \'userDeletion\')
                    <p class="text-error-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-4">
                <button type="button" class="btn-secondary" x-on:click="$dispatch(\'close\')">
                    {{ __(\'إلغاء\') }}
                </button>

                <button type="submit" class="btn-error">
                    {{ __(\'حذف الحساب\') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>


