<form method="POST" action="{{ route('books.store') }}">
@csrf    
<input type="text" id="title" name="title" required>
<button type="submit">Save Book</button>
</form>

<div class="mb-5">
    <label for="book_category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
    <select name="book_category_id" id="book_category_id" class="w-full border p-2">
        <option value="">-- None --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ (old('book_category_id', $book->book_category_id ?? '') == $category->id) ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>