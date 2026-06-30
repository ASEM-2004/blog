<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة مقال</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>
<body>

    <h1>إضافة مقال جديد</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div>
            <label>العنوان</label>
            <input type="text" name="title" value="{{ old('title') }}">
            @error('title')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>المحتوى</label>
            <textarea name="body">{{ old('body') }}</textarea>
            @error('body')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>التصنيف</label>
            <select name="category_id">
                <option value="">-- اختر تصنيف --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">نشر المقال</button>
    </form>

    <a href="{{ route('posts.index') }}">رجوع</a>

</body>
</html>