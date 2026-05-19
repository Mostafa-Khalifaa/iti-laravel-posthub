<x-app-layout>
    {{-- No header slot — we build the post header ourselves --}}

    <div style="max-width:700px; margin:0 auto; padding-top:2.5rem;">

        {{-- Breadcrumb --}}
        <div style="margin-bottom:1.75rem;">
            <a href="{{ route('posts.index') }}" style="font-size:0.8rem; color:#8a9aaa; text-decoration:none;">
                ← All posts
            </a>
        </div>

        {{-- Post header --}}
        <div style="margin-bottom:2rem;">
            <h1 style="font-size:2.2rem; line-height:1.2; margin:0 0 1rem; color:#1e2830;">
                {{ $post->title }}
            </h1>
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem;">
                <div style="display:flex; align-items:center; gap:0.85rem;">
                    <div style="width:34px; height:34px; border-radius:50%; background:#708090; display:flex; align-items:center; justify-content:center; font-size:0.78rem; font-weight:600; color:#FAF3E0;">
                        {{ strtoupper(substr($post->author->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:0.875rem; font-weight:500; color:#1e2830;">{{ $post->author->name }}</div>
                        <div style="font-size:0.75rem; color:#8a9aaa;">{{ $post->created_at->format('F j, Y') }}</div>
                    </div>
                </div>
                <div style="display:flex; gap:0.5rem;">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                          onsubmit="return confirm('Move to trash?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" style="color:#b03a2e;">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Cover image --}}
        @if($post->image)
            <img src="{{ $post->image }}" alt="{{ $post->title }}"
                 style="width:100%; max-height:380px; object-fit:cover; border-radius:10px; border:1px solid #edf2f6; margin-bottom:2rem;">
        @endif

        {{-- Post content --}}
        <div style="font-size:1rem; line-height:1.85; color:#3d4f5e; margin-bottom:2.5rem; white-space:pre-line;">
            {{ $post->content }}
        </div>

        {{-- Divider + meta --}}
        <div style="border-top:1px solid #edf2f6; padding-top:1.5rem; margin-bottom:2.5rem;">
            <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap; font-size:0.8rem; color:#8a9aaa;">
                <span>Slug: <code style="font-family:monospace; background:#f0ece4; padding:0.1rem 0.35rem; border-radius:3px; font-size:0.75rem; color:#5e7080;">{{ $post->slug }}</code></span>
                <span>·</span>
                <span>{{ $post->comments()->count() }} {{ $post->comments()->count() === 1 ? 'comment' : 'comments' }}</span>
                <span>·</span>
                <span>{{ $post->author->email }}</span>
            </div>
        </div>

        {{-- Comments --}}
        <div id="comments" style="margin-bottom:3rem;">
            <h3 style="font-size:1.1rem; margin:0 0 1.25rem;">
                Comments
                @if($post->comments->isNotEmpty())
                    <span style="font-size:0.8rem; font-weight:500; color:#8a9aaa; font-family:'DM Sans',sans-serif;">({{ $post->comments->count() }})</span>
                @endif
            </h3>

            @if($post->comments->isNotEmpty())
                <div style="display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem;">
                    @foreach($post->comments as $comment)
                        <div class="comment-card">
                            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:0.6rem; flex-wrap:wrap; gap:0.5rem;">
                                <div style="display:flex; align-items:center; gap:0.6rem;">
                                    <div style="width:28px; height:28px; border-radius:50%; background:#708090; display:flex; align-items:center; justify-content:center; font-size:0.65rem; font-weight:600; color:#FAF3E0;">
                                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                    </div>
                                    <span style="font-size:0.85rem; font-weight:500; color:#1e2830;">{{ $comment->user->name }}</span>
                                </div>
                                <span style="font-size:0.75rem; color:#8a9aaa;">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>

                            <p style="font-size:0.875rem; color:#3d4f5e; line-height:1.65; margin:0 0 0.75rem;">{{ $comment->body }}</p>

                            <form action="{{ route('comments.like', $comment->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @php $liked = $comment->likes()->where('user_id', auth()->id())->exists(); @endphp
                                <button type="submit" class="like-btn {{ $liked ? 'liked' : '' }}">
                                    <svg width="13" height="13" fill="{{ $liked ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                    </svg>
                                    {{ $comment->likes()->count() ?: '' }} {{ $liked ? 'Liked' : 'Like' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="font-family:'Newsreader',serif; font-style:italic; color:#8a9aaa; font-size:0.95rem; margin:0 0 1.75rem;">
                    No comments yet. Be the first.
                </p>
            @endif

            {{-- Comment form --}}
            <form action="{{ route('comments.store', $post->id) }}" method="POST">
                @csrf
                <label class="form-label" for="body">Leave a comment</label>
                <textarea name="body"
                          id="body"
                          rows="4"
                          required
                          placeholder="What do you think?"
                          class="form-textarea {{ $errors->has('body') ? 'is-invalid' : '' }}"
                          style="margin-bottom:0.75rem; resize:vertical;"></textarea>
                @error('body')
                    <div class="form-error" style="margin-top:-0.5rem; margin-bottom:0.75rem;">{{ $message }}</div>
                @enderror
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn btn-primary">Post comment</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>