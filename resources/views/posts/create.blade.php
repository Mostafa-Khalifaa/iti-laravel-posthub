<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
            <h2>New post</h2>
            <a href="{{ route('posts.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        </div>
    </x-slot>

    <div style="max-width:640px; margin:1.5rem auto 0;">
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Title --}}
            <div style="margin-bottom:1.5rem;">
                <label class="form-label" for="title">Title</label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Give your post a title…"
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
                          placeholder="Write something…"
                          class="form-textarea {{ $errors->has('content') ? 'is-invalid' : '' }}"
                          style="resize:vertical; font-size:0.9rem; line-height:1.7;">{{ old('content') }}</textarea>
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
                    <option value="">Select author…</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('author_id') == $user->id ? 'selected' : '' }}>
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
                <label class="form-label" for="image">
                    Cover image
                    <span style="font-weight:400; color:#8a9aaa;">(optional)</span>
                </label>
                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="form-file"
                       onchange="previewImg(this)">
                <div id="img-preview" style="display:none; margin-top:0.75rem;">
                    <img id="preview-img" src="" alt="Preview"
                         style="max-height:200px; border-radius:7px; border:1px solid #dde8ee; object-fit:cover;">
                </div>
                <p style="font-size:0.75rem; color:#8a9aaa; margin-top:0.35rem;">JPG, PNG, GIF or WebP</p>
                @error('image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div style="display:flex; gap:0.75rem; justify-content:flex-end; padding-top:1.25rem; border-top:1px solid #edf2f6;">
                <a href="{{ route('posts.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Publish post</button>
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