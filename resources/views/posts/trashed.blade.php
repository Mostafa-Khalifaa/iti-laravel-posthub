<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
            <div>
                <h2>Trash</h2>
                <p>{{ $posts->total() }} deleted {{ $posts->total() === 1 ? 'post' : 'posts' }}</p>
            </div>
            <a href="{{ route('posts.index') }}" class="btn btn-ghost btn-sm">← All posts</a>
        </div>
    </x-slot>

    <div style="margin-top:0.5rem;">
        @if($posts->isEmpty())
            <div style="text-align:center; padding:5rem 2rem; border:1px solid #dde8ee; border-radius:10px; background:#fff;">
                <p style="font-family:'Newsreader',serif; font-style:italic; font-size:1.1rem; color:#8a9aaa; margin:0 0 1rem;">
                    The trash is empty.
                </p>
                <a href="{{ route('posts.index') }}" class="btn btn-outline">Go to all posts</a>
            </div>
        @else
            <div style="border:1px solid #dde8ee; border-radius:10px; overflow:hidden; background:#fff;">

                {{-- Header row --}}
                <div style="display:grid; grid-template-columns:52px 1fr 140px 160px 180px; gap:0; padding:0.7rem 1rem; border-bottom:2px solid #edf2f6;">
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;"></div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Post</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Author</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase;">Deleted</div>
                    <div style="font-size:0.7rem; color:#8a9aaa; font-weight:600; letter-spacing:0.07em; text-transform:uppercase; text-align:right;">Actions</div>
                </div>

                @foreach ($posts as $post)
                    <div style="display:grid; grid-template-columns:52px 1fr 140px 160px 180px; gap:0; padding:0.85rem 1rem; {{ !$loop->last ? 'border-bottom:1px solid #edf2f6;' : '' }} align-items:center; opacity:0.75; transition:opacity .1s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.75'">

                        {{-- Image --}}
                        <div>
                            @if($post->image)
                                <img src="{{ $post->image }}" alt="" class="thumb" style="opacity:0.6; filter:grayscale(30%);">
                            @else
                                <div style="width:44px;height:44px;border-radius:5px;background:#fdf3f2;display:flex;align-items:center;justify-content:center;">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="#e8b4ae" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/></svg>
                                </div>
                            @endif
                        </div>

                        {{-- Title --}}
                        <div style="min-width:0; padding-right:1rem;">
                            <div style="font-size:0.9rem; font-weight:500; color:#5e7080; text-decoration:line-through; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $post->title }}">
                                {{ $post->title }}
                            </div>
                            <div style="font-size:0.72rem; color:#b8c8d4; margin-top:2px;">/{{ $post->slug }}</div>
                        </div>

                        {{-- Author --}}
                        <div style="font-size:0.82rem; color:#8a9aaa; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $post->author->name }}
                        </div>

                        {{-- Deleted at --}}
                        <div>
                            <span style="font-size:0.75rem; background:#fdf3f2; color:#b03a2e; padding:0.18rem 0.5rem; border-radius:4px; font-weight:500;">
                                {{ $post->deleted_at->format('M j, Y') }}
                            </span>
                        </div>

                        {{-- Actions --}}
                        <div style="display:flex; gap:0.4rem; justify-content:flex-end;">
                            <form action="{{ route('posts.restore', $post->id) }}" method="POST"
                                  onsubmit="return confirm('Restore this post?')">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.75rem; color:#2d7a4f;">Restore</button>
                            </form>
                            <form action="{{ route('posts.forceDelete', $post->id) }}" method="POST"
                                  onsubmit="return confirm('Permanently delete? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.75rem; color:#b03a2e;">Delete forever</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="padding:1.25rem 0;">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</x-app-layout>