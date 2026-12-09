<div>
    @extends('layouts.admin')

@section('content')
<h2 class="mb-3">Create New Category</h2>

<form action="{{ route('admin.categories.store') }}" method="POST" class="card p-4">
    @csrf
    <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <button type="submit" class="btn btn-success">Save Category</button>
</form>
@endsection

    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
