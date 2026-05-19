<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Страница каталога</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen p-4">
    <h1 class="font-semibold text-2xl mb-4 text-center">Товары по категории</h1>
    <div class="grid grid-cols-4 gap-4">
        @foreach ($products as $product)
            <div class="border rounded-md border-gray-200 p-4 bg-gray-100">
                <div class="p-10 rounded-md bg-gray-500 text-white flex items-center justify-center min-h-60">
                    Здесь изображение
                </div>
                <h2 class="text-xl font-medium mt-2">{{ $product->brand->name }} {{ $product->name }}</h2>
                <p class="text-sm text-gray-600 line-clamp-1">{{ $product->description }}</p>
                <div class="rounded-lg mt-3 bg-gray-500 text-white px-4 py-1 max-w-fit">{{ $product->price }} Р.</div>
                <div class="grid grid-cols-2 gap-2 mt-3 h-10">
                    <button
                        class="rounded-md font-medium w-full h-full bg-green-200 text-green-800 cursor-pointer">Добавить
                        в
                        корзину</button>
                    <a href=""
                        class="rounded-md font-medium flex justify-center items-center w-full h-full bg-indigo-600 text-white">Подробнее
                        →</a>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>
