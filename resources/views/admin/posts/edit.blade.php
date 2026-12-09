<div>
    
<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>title</label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
        @error('title') <span>{{ $message }}</span> @enderror
    </div>

    <div>
        <label>category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>content</label>
        <textarea name="content" rows="5" required>{{ old('content', $post->content) }}</textarea>
    </div>

    <div>
        <label>post image</label>
        <input type="file" name="image" accept="image/*">
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" width="120">
        @endif
        @error('image') <span>{{ $message }}</span> @enderror
    </div>

    <button type="submit">save changes</button>
</form>
    <!-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh -->
</div>
