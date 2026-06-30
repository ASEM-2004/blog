<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة تصنيف</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <h1>إضافة تصنيف جديد</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div>
            <label>اسم التصنيف</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">حفظ</button>
    </form>

    <a href="{{ route('categories.index') }}">رجوع</a>

</body>
</html>