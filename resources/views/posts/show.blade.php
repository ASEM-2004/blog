<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <h1>{{ $post->title }}</h1>

    <p>{{ $post->body }}</p>

    <small>كتب بواسطة: {{ $post->user->name }}</small>

    <br><br>

    <a href="{{ route('posts.edit', $post) }}">تعديل</a>

    <form action="{{ route('posts.destroy', $post) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">حذف</button>
    </form>

    <a href="{{ route('posts.index') }}">رجوع</a>

    <hr>
    <h3>التعليقات</h3>

    @foreach($post->comments as $comment)
        <div>
            <strong>{{ $comment->user->name }}</strong>
            <p>{{ $comment->body }}</p>

            @if(auth()->id() === $comment->user_id)
                <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">حذف</button>
                </form>
            @endif
        </div>
    @endforeach

    <hr>
    <h3>أضف تعليق</h3>

    <form action="{{ route('comments.store', $post) }}" method="POST">
        @csrf
        <textarea name="body"></textarea>
        @error('body')
            <p style="color:red">{{ $message }}</p>
        @enderror
        <button type="submit">نشر التعليق</button>
    </form>

</body>
</html>