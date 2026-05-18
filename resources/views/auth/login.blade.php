<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div style="margin-bottom:1.5rem;">
        <h2 style="font-size:1.3rem; margin:0 0 0.25rem;">Sign in</h2>
        <p style="font-size:0.85rem; margin:0; color:#8a9aaa;">Welcome back to PostHub.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom:1.1rem;">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                   type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   placeholder="you@example.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div style="margin-bottom:1.25rem;">
            <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:0.4rem;">
                <label class="form-label" for="password" style="margin:0;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:0.78rem; color:#8a9aaa; text-decoration:none;">Forgot?</a>
                @endif
            </div>
            <input id="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                   type="password" name="password"
                   required autocomplete="current-password"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.82rem; color:#5e7080; margin-bottom:1.5rem; cursor:pointer;">
            <input id="remember_me" type="checkbox" name="remember" style="accent-color:#708090; width:14px; height:14px;">
            Keep me signed in
        </label>

        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:0.65rem;">
            Sign in
        </button>

        <div style="text-align:center; margin-top:1.25rem; font-size:0.82rem; color:#8a9aaa;">
            No account?
            <a href="{{ route('register') }}" style="color:#708090; text-decoration:none; font-weight:500;">Create one</a>
        </div>
    </form>
</x-guest-layout>
