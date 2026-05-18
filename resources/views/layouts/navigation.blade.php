<nav x-data="{ open: false }" class="nav-bar">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="flex justify-between items-center" style="height:56px;">

            {{-- Brand --}}
            <div class="flex items-center gap-7">
                <a href="{{ route('dashboard') }}" class="nav-logo-text">PostHub</a>

                {{-- Desktop links --}}
                <div class="hidden sm:flex items-center gap-0.5">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Overview
                    </a>
                    <a href="{{ route('posts.index') }}"
                       class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}">
                        Posts
                    </a>
                </div>
            </div>

            {{-- Right side --}}
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ route('posts.create') }}" class="btn-write">
                    + Write
                </a>

                {{-- User menu --}}
                <div class="relative" x-data="{ drop: false }">
                    <button @click="drop = !drop"
                            style="display:flex;align-items:center;gap:0.5rem;background:rgba(255,255,255,0.1);border:none;padding:0.3rem 0.65rem 0.3rem 0.4rem;border-radius:20px;cursor:pointer;color:#FAF3E0;font-size:0.85rem;font-family:'DM Sans',sans-serif;">
                        <div style="width:26px;height:26px;border-radius:50%;background:rgba(250,243,224,0.25);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:600;color:#FAF3E0;letter-spacing:0.02em;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        {{ Auth::user()->name }}
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" :style="drop ? 'transform:rotate(180deg);transition:.15s' : 'transition:.15s'"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="drop"
                         @click.away="drop = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         style="position:absolute;right:0;top:calc(100% + 6px);width:210px;background:#fff;border:1px solid #dde8ee;border-radius:10px;box-shadow:0 4px 16px rgba(30,40,48,0.1);z-index:200;overflow:hidden;">

                        <div style="padding:0.8rem 1rem;border-bottom:1px solid #edf2f6;">
                            <div style="font-size:0.82rem;font-weight:600;color:#1e2830;">{{ Auth::user()->name }}</div>
                            <div style="font-size:0.75rem;color:#8a9aaa;margin-top:1px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           style="display:flex;align-items:center;gap:0.6rem;padding:0.7rem 1rem;font-size:0.85rem;color:#3d4f5e;text-decoration:none;transition:background .12s;"
                           onmouseover="this.style.background='#f8f4ec'" onmouseout="this.style.background=''">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profile settings
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    style="display:flex;align-items:center;gap:0.6rem;width:100%;padding:0.7rem 1rem;font-size:0.85rem;color:#b03a2e;background:none;border:none;cursor:pointer;border-top:1px solid #edf2f6;font-family:'DM Sans',sans-serif;text-align:left;transition:background .12s;"
                                    onmouseover="this.style.background='#fdf3f2'" onmouseout="this.style.background=''">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile hamburger --}}
            <button @click="open = !open" class="sm:hidden"
                    style="background:none;border:none;padding:0.4rem;cursor:pointer;color:#FAF3E0;">
                <svg x-show="!open" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         style="border-top:1px solid rgba(255,255,255,0.1);background:#556070;">
        <div style="padding:0.75rem 1.25rem;display:flex;flex-direction:column;gap:0.25rem;">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="display:block;">Overview</a>
            <a href="{{ route('posts.index') }}" class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" style="display:block;">Posts</a>
            <a href="{{ route('posts.create') }}" class="nav-link" style="display:block;">+ Write new post</a>
            <a href="{{ route('profile.edit') }}" class="nav-link" style="display:block;">Profile</a>
        </div>
        <div style="padding:0.75rem 1.25rem;border-top:1px solid rgba(255,255,255,0.08);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;width:100%;text-align:left;color:rgba(250,243,224,0.8);">Sign out</button>
            </form>
        </div>
    </div>
</nav>
