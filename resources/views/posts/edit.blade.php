<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المقال</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <h1>تعديل المقال</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>العنوان</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}">
            @error('title')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>المحتوى</label>
            <textarea name="body">{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>التصنيف</label>
            <select name="category_id">
                <option value="">-- اختر تصنيف --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ $post->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">حفظ التعديلات</button>
    </form>

    <a href="{{ route('posts.index') }}">رجوع</a>

</body>
</html>