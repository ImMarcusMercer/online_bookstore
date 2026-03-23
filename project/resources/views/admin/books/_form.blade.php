{{-- resources/views/admin/books/_form.blade.php --}}
@if ($errors->any())
    <div style="background:#fff; padding:10px; border:1px solid #f00; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label>Category</label><br>
    <select name="category_id" required>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}"
                @selected(old('category_id', $book->category_id ?? '') == $cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label>Title</label><br>
    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" required>
</div>

<div>
    <label>Author</label><br>
    <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" required>
</div>

<div>
    <label>ISBN</label><br>
    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" required>
</div>

<div>
    <label>Price</label><br>
    <input type="number" step="0.01" name="price" value="{{ old('price', $book->price ?? 0) }}" required>
</div>

<div>
    <label>Stock Quantity</label><br>
    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $book->stock_quantity ?? 0) }}" required>
</div>

<div>
    <label>Description</label><br>
    <textarea name="description">{{ old('description', $book->description ?? '') }}</textarea>
</div>

<div>
    <label>Cover Image</label><br>
    <input type="file" name="cover_image" accept="image/*">
    @if (!empty($book?->cover_image))
        <div style="margin-top:8px;">
            <img src="{{ asset('storage/'.$book->cover_image) }}" alt="cover" style="max-height:120px;">
        </div>
    @endif
</div>