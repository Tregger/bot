<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title ?? 'Default title'}}</title>
</head>
<body>
<header>
    <a href="{{ route('conversations.index') }}">Main</a>
</header>

<main>
    <div>какой то текст до контента</div>
    {{ $slot }}
    <div>какой то текст после контента</div>
</main>
</body>
</html>
