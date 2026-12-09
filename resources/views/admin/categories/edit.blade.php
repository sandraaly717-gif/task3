<div>
    @extends('layouts.admin')

@section('content')
<h2 class="mb-3">Edit Category: {{ $category->name }}</h2>

<form action="{{ route('admin.categories.update', $category) }}" method="POST" class="card p-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <button type="submit" class="btn btn-warning">Update Category</button>
</form>
@endsection

    <!-- An unexamined life is not worth living. - Socrates -->
</div>
