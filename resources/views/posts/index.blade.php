<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>المقالات</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <h1>كل المقالات</h1>

    <a href="{{ route('posts.create') }}">أضف مقال جديد</a>

    <hr>

    <h3>التصنيفات</h3>
    <a href="{{ route('posts.index') }}">الكل</a>
    @foreach($categories as $category)
        | <a href="{{ route('posts.index', ['category_id' => $category->id]) }}">{{ $category->name }}</a>
    @endforeach

    <hr>

    @foreach($posts as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->body }}</p>
            <small>التصنيف: {{ $post->category->name ?? 'بدون تصنيف' }}</small>
            <br>
            <a href="{{ route('posts.show', $post) }}">اقرأ أكثر</a>
        </div>
    @endforeach

</body>
</html>