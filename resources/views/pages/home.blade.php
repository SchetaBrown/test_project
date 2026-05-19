<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Главная страница</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen p-4">
    <h1 class="font-semibold text-2xl mb-4 text-center">Категории товаров</h1>
    <div class="flex gap-2">
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                class="flex items-center justify-center rounded-md border border-gray-200 bg-gray-100 size-60">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</body>

</html>
