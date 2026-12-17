<section x-data="{
    current_password: '',
    password: '',
    password_confirmation: '',
    busy: false,
    saved: false,
    errors: {},
    async save() {
        if (this.busy) return;
        this.busy = true;
        this.saved = false;
        this.errors = {};
        try {
            const res = await fetch('{{ route('password.update') }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    current_password: this.current_password,
                    password: this.password,
                    password_confirmation: this.password_confirmation
                })
            });
            const data = await res.json();
            if (!res.ok) {
                this.errors = data.errors || {};
                return;
            }
            this.current_password = '';
            this.password = '';
            this.password_confirmation = '';
            this.saved = true;
            setTimeout(() => this.saved = false, 2000);
        } finally {
            this.busy = false;
        }
    }
}">
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-zinc-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form @submit.prevent="save()" class="mt-6 space-y-6">
        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" x-model="current_password" autocomplete="current-password" />
            <p x-show="errors.current_password" x-text="errors.current_password?.[0]" class="mt-2 text-sm text-red-400"></p>
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" x-model="password" autocomplete="new-password" />
            <p x-show="errors.password" x-text="errors.password?.[0]" class="mt-2 text-sm text-red-400"></p>
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" x-model="password_confirmation" autocomplete="new-password" />
            <p x-show="errors.password_confirmation" x-text="errors.password_confirmation?.[0]" class="mt-2 text-sm text-red-400"></p>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button x-bind:disabled="busy">{{ __('Save') }}</x-primary-button>

            <p x-show="saved" x-transition class="text-sm text-emerald-400">{{ __('Saved.') }}</p>
        </div>
    </form>
</section>
