<section x-data="{
    name: @js(old('name', $user->name)),
    email: @js(old('email', $user->email)),
    busy: false,
    saved: false,
    errors: {},
    async save() {
        if (this.busy) return;
        this.busy = true;
        this.saved = false;
        this.errors = {};
        try {
            const res = await fetch('{{ route('profile.update') }}', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ name: this.name, email: this.email })
            });
            const data = await res.json();
            if (!res.ok) {
                this.errors = data.errors || {};
                return;
            }
            this.name = data.name;
            this.email = data.email;
            this.saved = true;
            setTimeout(() => this.saved = false, 2000);
        } finally {
            this.busy = false;
        }
    }
}">
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-zinc-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form @submit.prevent="save()" class="mt-6 space-y-6">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" x-model="name" required autofocus autocomplete="name" />
            <p x-show="errors.name" x-text="errors.name?.[0]" class="mt-2 text-sm text-red-400"></p>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" x-model="email" required autocomplete="username" />
            <p x-show="errors.email" x-text="errors.email?.[0]" class="mt-2 text-sm text-red-400"></p>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-white">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-zinc-400 hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button x-bind:disabled="busy">{{ __('Save') }}</x-primary-button>

            <p x-show="saved" x-transition class="text-sm text-emerald-400">{{ __('Saved.') }}</p>
        </div>
    </form>
</section>
