<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $pageTitle }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .user-card { background: #fff; border: 1px solid #ccc; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>{{ $pageTitle }}</h1>
    <p><b>وضعیت:</b> {{ $connectionMessage }}</p>

    {{-- Now we work with an object, not an array --}}
    @if ($user)
        <h3>اطلاعات کاربر پیدا شده:</h3>
        <div class="user-card">
            <p><strong>شناسه:</strong> {{ $user->id }}</p>
            <p><strong>نام کاربری:</strong> {{ $user->username }}</p>
            <p><strong>ایمیل:</strong> {{ $user->email }}</p>
        </div>
    @else
        <p>هیچ کاربری با این شناسه پیدا نشد.</p>
    @endif

</body>
</html>