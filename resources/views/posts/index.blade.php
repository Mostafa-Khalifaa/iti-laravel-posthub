<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div>
                <h2>All Posts</h2>
                <p>{{ \App\Models\Post::count() }} posts published</p>
            </div>
            <div style="display:flex; gap:0.6rem; align-items:center;">
                <a href="{{ route('posts.trashed') }}" class="btn btn-ghost btn-sm">
                    Trash
                </a>
                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                    + New post
                </a>
            </div>
        </div>
    </x-slot>

    <div style="margin-top:0.5rem;">
        @if($posts->isEmpty())
            <div style="text-align:center; padding:5rem 2rem; border:1px solid #dde8ee; border-radius:10px; background:#fff;">
                <p style="font-family:'Newsreader',serif; font-style:italic; font-size:1.25rem; color:#8a9aaa; margin:0 0 1.25rem;">
                    Nothing published yet.
                </p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary">Write your first post</a>
            </div>
        @else
            <div style="border:1px solid #dde8ee; border-radius:10px; overflow:hidden; background:#fff;">

                {{-- Table header --}}
                <div style="display:grid; grid-template-columns:40px 52px 1fr 160px 120px 120px; gap:0; padding:0.7rem 1rem; border-bottom:2px solid #edf2f6;">
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">#</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;"></div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Post</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Author</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Published</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase; text-align:right;">Actions</div>
                </div>

                @foreach ($posts as $post)
                    <div style="display:grid; grid-template-columns:40px 52px 1fr 160px 120px 120px; gap:0; padding:0.85rem 1rem; {{ !$loop->last ? 'border-bottom:1px solid #edf2f6;' : '' }} align-items:center; transition:background .1s;" onmouseover="this.style.background='#faf8f4'" onmouseout="this.style.background=''">

                        {{-- # --}}
                        <div style="font-size:0.78rem; color:#b8c8d4;">{{ $post->id }}</div>

                        {{-- Image --}}
                        <div>
                            @if($post->image)
                                <img src="{{ $post->image }}" alt="" class="thumb">
                            @else
                                <div style="width:44px;height:44px;border-radius:5px;background:#f0ece4;display:flex;align-items:center;justify-content:center;">
                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#c8d8e0" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 16l5-5 4 4 3-3 6 6"/></svg>
                                </div>
                            @endif
                        </div>

                        {{-- Title + slug --}}
                        <div style="min-width:0; padding-right:1rem;">
                            <a href="{{ route('posts.show', $post->id) }}"
                               style="font-size:0.9rem; font-weight:500; color:#1e2830; text-decoration:none; display:block; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                               title="{{ $post->title }}">
                                {{ $post->title }}
                            </a>
                            <div style="font-size:0.72rem; color:#b8c8d4; margin-top:2px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                /{{ $post->slug }}
                            </div>
                        </div>

                        {{-- Author --}}
                        <div style="display:flex; align-items:center; gap:0.5rem;">
                            <div style="width:24px; height:24px; border-radius:50%; background:#708090; display:flex; align-items:center; justify-content:center; font-size:0.65rem; font-weight:600; color:#FAF3E0; flex-shrink:0;">
                                {{ strtoupper(substr($post->author->name, 0, 1)) }}
                            </div>
                            <span style="font-size:0.82rem; color:#5e7080; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $post->author->name }}</span>
                        </div>

                        {{-- Date --}}
                        <div style="font-size:0.8rem; color:#8a9aaa;">
                            {{ $post->created_at->format('M j, Y') }}
                        </div>

                        {{-- Actions --}}
                        <div style="display:flex; gap:0.35rem; justify-content:flex-end;">
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-ghost btn-sm" style="font-size:0.75rem;">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                  onsubmit="return confirm('Move to trash?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.75rem; color:#b03a2e;">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div style="padding:1.25rem 0;">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</x-app-layout>