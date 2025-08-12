<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="mt-6 space-y-6">
        <!-- Current Password -->
        <x-fields.password-field name="current_password" label="{{ __('Current Password') }}" model="current_password"
            autocomplete="current-password" required :error="$errors->first('current_password')" />

        <!-- New Password -->
        <x-fields.password-field name="password" label="{{ __('New Password') }}" model="password"
            autocomplete="new-password" required :error="$errors->first('password')" />

        <!-- Confirm Password -->
        <x-fields.password-field name="password_confirmation" label="{{ __('Confirm Password') }}"
            model="password_confirmation" autocomplete="new-password" required :error="$errors->first('password_confirmation')" />

        <div class="flex items-center gap-4">
            <button>{{ __('Save') }}</button>

            <x-action-message class="me-3" on="password-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>
</section>
