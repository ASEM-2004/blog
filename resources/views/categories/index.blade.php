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