<x-guest-layout>
    <div style="margin-bottom:1.5rem;">
        <h2 style="font-size:1.3rem; margin:0 0 0.25rem;">Create account</h2>
        <p style="font-size:0.85rem; margin:0; color:#8a9aaa;">Join PostHub and start writing.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom:1.1rem;">
            <label class="form-label" for="name">Full name</label>
            <input id="name" class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   placeholder="Jane Smith">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div style="margin-bottom:1.1rem;">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                   type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div style="margin-bottom:1.1rem;">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                   type="password" name="password"
                   required autocomplete="new-password"
                   placeholder="At least 8 characters">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div style="margin-bottom:1.75rem;">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation"
                   class="form-input {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                   type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Same as above">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:0.65rem;">
            Create account
        </button>

        <div style="text-align:center; margin-top:1.25rem; font-size:0.82rem; color:#8a9aaa;">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#708090; text-decoration:none; font-weight:500;">Sign in</a>
        </div>
    </form>
</x-guest-layout>
