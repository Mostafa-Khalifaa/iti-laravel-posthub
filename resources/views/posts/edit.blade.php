<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
            <h2>Edit post</h2>
            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-ghost btn-sm">← Cancel</a>
        </div>
    </x-slot>

    <div style="max-width:640px; margin:1.5rem auto 0;">
        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div style="margin-bottom:1.5rem;">
                <label class="form-label" for="title">Title</label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $post->title) }}"
                       class="form-input {{ $errors->has('title') ? 'is-invalid' : '' }}"
                       style="font-size:1rem;">
                @error('title')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Content --}}
            <div style="margin-bottom:1.5rem;">
                <label class="form-label" for="content">Content</label>
                <textarea id="content"
                          name="content"
                          rows="10"
                          class="form-textarea {{ $errors->has('content') ? 'is-invalid' : '' }}"
                          style="resize:vertical; font-size:0.9rem; line-height:1.7;">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Author --}}
            <div style="margin-bottom:1.5rem;">
                <label class="form-label" for="author_id">Published under</label>
                <select id="author_id"
                        name="author_id"
                        class="form-select {{ $errors->has('author_id') ? 'is-invalid' : '' }}">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('author_id', $post->author_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('author_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Cover image --}}
            <div style="margin-bottom:2rem;">
                <label class="form-label" for="image">Cover image</label>

                @if($post->image)
                    <div style="display:flex; gap:1rem; align-items:flex-start; margin-bottom:0.85rem; padding:0.85rem; border:1px solid #edf2f6; border-radius:8px; background:#faf8f4;">
                        <img src="{{ $post->image }}" alt="Current cover"
                             style="height:80px; width:120px; border-radius:5px; object-fit:cover; flex-shrink:0;">
                        <div>
                            <div style="font-size:0.8rem; font-weight:500; color:#3d4f5e; margin-bottom:0.25rem;">Current cover</div>
                            <div style="font-size:0.75rem; color:#8a9aaa;">Upload a new image to replace it.</div>
                        </div>
                    </div>
                @endif

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="form-file"
                       onchange="previewImg(this)">
                <div id="img-preview" style="display:none; margin-top:0.75rem;">
                    <img id="preview-img" src="" alt="New cover"
                         style="max-height:180px; border-radius:7px; border:1px solid #dde8ee; object-fit:cover;">
                    <p style="font-size:0.75rem; color:#8a9aaa; margin-top:0.3rem;">New cover preview</p>
                </div>
                @error('image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div style="display:flex; gap:0.75rem; justify-content:flex-end; padding-top:1.25rem; border-top:1px solid #edf2f6;">
                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>

    <script>
        function previewImg(input) {
            const wrap = document.getElementById('img-preview');
            const img  = document.getElementById('preview-img');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.style.display = 'none';
            }
        }
    </script>
</x-app-layout>