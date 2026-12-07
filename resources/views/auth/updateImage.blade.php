<div>
    <form method="POST" action="{{ route('image.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <input type="file" name="image" accept="image/*">
    <x-input-error :messages="$errors->get('image')" class="mt-2" />

    <button type="submit">Update Image</button>
</form>
</div>
