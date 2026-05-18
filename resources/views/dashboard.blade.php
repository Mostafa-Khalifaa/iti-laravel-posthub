<x-app-layout>
    @php
        $totalPosts  = \App\Models\Post::count();
        $trashed     = \App\Models\Post::onlyTrashed()->count();
        $myPosts     = Auth::user()->posts()->count();
        $recentPosts = \App\Models\Post::with('author')->latest()->take(8)->get();
        $hour        = (int) now()->format('H');
        $greeting    = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    @endphp

    {{-- No page-header slot — we do our own welcome area --}}

    <div style="padding-top: 2.5rem;">

        {{-- Welcome row --}}
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; margin-bottom:2.5rem;">
            <div>
                <p style="font-size:0.8rem; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; color:#8a9aaa; margin:0 0 0.35rem;">
                    {{ now()->format('l, F j') }}
                </p>
                <h1 style="font-size:2rem; margin:0 0 0.3rem; color:#1e2830;">
                    {{ $greeting }}, {{ explode(' ', Auth::user()->name)[0] }}.
                </h1>
                <p style="margin:0; font-size:0.9rem; color:#8a9aaa;">
                    Your writing space is ready.
                </p>
            </div>
            <a href="{{ route('posts.create') }}" class="btn btn-primary" style="align-self:center; padding:0.6rem 1.3rem;">
                + New Post
            </a>
        </div>

        {{-- Numbers strip (minimal, not card-boxes) --}}
        <div style="display:flex; gap:0; border:1px solid #dde8ee; border-radius:10px; overflow:hidden; background:#fff; margin-bottom:2.5rem;">

            <div style="flex:1; padding:1.3rem 1.5rem; border-right:1px solid #dde8ee;">
                <div style="font-size:2rem; font-weight:600; color:#1e2830; font-family:'Newsreader',serif; line-height:1;">
                    {{ number_format($totalPosts) }}
                </div>
                <div style="font-size:0.78rem; color:#8a9aaa; margin-top:0.3rem; font-weight:500; text-transform:uppercase; letter-spacing:0.06em;">
                    Total posts
                </div>
            </div>

            <div style="flex:1; padding:1.3rem 1.5rem; border-right:1px solid #dde8ee;">
                <div style="font-size:2rem; font-weight:600; color:#1e2830; font-family:'Newsreader',serif; line-height:1;">
                    {{ $myPosts }}
                </div>
                <div style="font-size:0.78rem; color:#8a9aaa; margin-top:0.3rem; font-weight:500; text-transform:uppercase; letter-spacing:0.06em;">
                    Your posts
                </div>
            </div>

            <div style="flex:1; padding:1.3rem 1.5rem; border-right:1px solid #dde8ee;">
                <div style="font-size:2rem; font-weight:600; color:#1e2830; font-family:'Newsreader',serif; line-height:1;">
                    {{ \App\Models\User::count() }}
                </div>
                <div style="font-size:0.78rem; color:#8a9aaa; margin-top:0.3rem; font-weight:500; text-transform:uppercase; letter-spacing:0.06em;">
                    Writers
                </div>
            </div>

            @if($trashed > 0)
            <div style="flex:1; padding:1.3rem 1.5rem;">
                <div style="font-size:2rem; font-weight:600; color:#b03a2e; font-family:'Newsreader',serif; line-height:1;">
                    {{ $trashed }}
                </div>
                <div style="font-size:0.78rem; color:#8a9aaa; margin-top:0.3rem; font-weight:500; text-transform:uppercase; letter-spacing:0.06em;">
                    <a href="{{ route('posts.trashed') }}" style="color:#8a9aaa; text-decoration:none;">In trash</a>
                </div>
            </div>
            @else
            <div style="flex:1; padding:1.3rem 1.5rem;">
                <div style="font-size:2rem; font-weight:600; color:#1e2830; font-family:'Newsreader',serif; line-height:1;">0</div>
                <div style="font-size:0.78rem; color:#8a9aaa; margin-top:0.3rem; font-weight:500; text-transform:uppercase; letter-spacing:0.06em;">In trash</div>
            </div>
            @endif
        </div>

        {{-- Two-column layout: recent posts + sidebar --}}
        <div style="display:grid; grid-template-columns:1fr 260px; gap:1.75rem; align-items:start;">

            {{-- Recent posts --}}
            <div>
                <div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:1.1rem;">
                    <h2 style="font-size:1.1rem; margin:0;">Recent Posts</h2>
                    <a href="{{ route('posts.index') }}" style="font-size:0.82rem; color:#708090; text-decoration:none; font-weight:500;">
                        See all →
                    </a>
                </div>

                @if($recentPosts->isEmpty())
                    <div style="border:1px solid #dde8ee; border-radius:10px; padding:3rem 2rem; text-align:center; background:#fff;">
                        <p style="font-size:1rem; font-family:'Newsreader',serif; font-style:italic; color:#8a9aaa; margin:0 0 1rem;">
                            Nothing here yet. Start writing.
                        </p>
                        <a href="{{ route('posts.create') }}" class="btn btn-outline">Write your first post</a>
                    </div>
                @else
                    <div style="border:1px solid #dde8ee; border-radius:10px; overflow:hidden; background:#fff;">
                        @foreach($recentPosts as $i => $post)
                            <div style="padding:1rem 1.25rem; {{ !$loop->last ? 'border-bottom:1px solid #edf2f6;' : '' }} display:flex; align-items:center; justify-content:space-between; gap:1rem; transition:background .1s;" onmouseover="this.style.background='#faf8f4'" onmouseout="this.style.background=''">
                                <div style="min-width:0; flex:1;">
                                    <a href="{{ route('posts.show', $post->id) }}"
                                       style="font-size:0.925rem; font-weight:500; color:#1e2830; text-decoration:none; display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                       title="{{ $post->title }}">
                                        {{ $post->title }}
                                    </a>
                                    <div style="display:flex; align-items:center; gap:0.6rem; margin-top:0.25rem;">
                                        <span style="font-size:0.75rem; color:#8a9aaa;">{{ $post->author->name }}</span>
                                        <span style="width:3px; height:3px; border-radius:50%; background:#c8d8e0; display:inline-block;"></span>
                                        <span style="font-size:0.75rem; color:#8a9aaa;">{{ $post->created_at->format('M j') }}</span>
                                    </div>
                                </div>
                                <div style="display:flex; gap:0.4rem; flex-shrink:0;">
                                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-ghost btn-sm" style="font-size:0.75rem; padding:0.25rem 0.6rem;">Edit</a>
                                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline btn-sm" style="font-size:0.75rem; padding:0.25rem 0.6rem;">View</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                {{-- Quick links --}}
                <div>
                    <div class="section-title">Quick links</div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <a href="{{ route('posts.create') }}"
                           style="display:flex; align-items:center; justify-content:space-between; padding:0.65rem 0.9rem; border-radius:7px; font-size:0.875rem; color:#1e2830; text-decoration:none; transition:background .12s;"
                           onmouseover="this.style.background='#fff';this.style.border='1px solid #dde8ee';this.style.margin='-1px'" onmouseout="this.style.background='';this.style.border='';this.style.margin=''">
                            <span>Write new post</span>
                            <span style="color:#8a9aaa;">→</span>
                        </a>
                        <a href="{{ route('posts.index') }}"
                           style="display:flex; align-items:center; justify-content:space-between; padding:0.65rem 0.9rem; border-radius:7px; font-size:0.875rem; color:#1e2830; text-decoration:none; transition:background .12s;"
                           onmouseover="this.style.background='#fff';this.style.border='1px solid #dde8ee';this.style.margin='-1px'" onmouseout="this.style.background='';this.style.border='';this.style.margin=''">
                            <span>All posts</span>
                            <span style="color:#8a9aaa;">→</span>
                        </a>
                        <a href="{{ route('posts.trashed') }}"
                           style="display:flex; align-items:center; justify-content:space-between; padding:0.65rem 0.9rem; border-radius:7px; font-size:0.875rem; color:#1e2830; text-decoration:none; transition:background .12s;"
                           onmouseover="this.style.background='#fff';this.style.border='1px solid #dde8ee';this.style.margin='-1px'" onmouseout="this.style.background='';this.style.border='';this.style.margin=''">
                            <span>Trash</span>
                            @if($trashed > 0)
                                <span style="background:#fdf3f2; color:#b03a2e; font-size:0.7rem; font-weight:600; padding:0.1rem 0.4rem; border-radius:4px;">{{ $trashed }}</span>
                            @else
                                <span style="color:#8a9aaa;">→</span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           style="display:flex; align-items:center; justify-content:space-between; padding:0.65rem 0.9rem; border-radius:7px; font-size:0.875rem; color:#1e2830; text-decoration:none; transition:background .12s;"
                           onmouseover="this.style.background='#fff';this.style.border='1px solid #dde8ee';this.style.margin='-1px'" onmouseout="this.style.background='';this.style.border='';this.style.margin=''">
                            <span>Settings</span>
                            <span style="color:#8a9aaa;">→</span>
                        </a>
                    </div>
                </div>

                {{-- Account card --}}
                <div style="border:1px solid #dde8ee; border-radius:10px; padding:1.1rem 1.15rem; background:#fff;">
                    <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.85rem;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#708090; display:flex; align-items:center; justify-content:center; color:#FAF3E0; font-size:0.82rem; font-weight:600; flex-shrink:0;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:0.875rem; font-weight:600; color:#1e2830;">{{ Auth::user()->name }}</div>
                            <div style="font-size:0.75rem; color:#8a9aaa; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:170px;">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-sm" style="width:100%; justify-content:center;">
                        Edit profile
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
