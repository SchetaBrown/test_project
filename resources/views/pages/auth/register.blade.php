<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Регистрация</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen flex items-center justify-center p-4">
    <div class="min-w-120 bg-gray-100 border border-gray-300 p-4 rounded-lg">
        <h1 class="font-semibold text-2xl text-center">Регистрация в системе!</h1>
        <form action="{{ route('register.store') }}" class="w-full mt-2 space-y-2" method="POST">
            @csrf
            <div class="flex flex-col gap-1">
                <label for="login" class="text-gray-900 font-medium">Логин</label>
                <input type="text" name="login" placeholder="Введите ваш логин..."
                    class="w-full min-h-10 border border-gray-300 bg-white rounded-md pl-4">
                @error('login')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="login" class="text-gray-900 font-medium">Email</label>
                <input type="email" name="email" placeholder="Введите ваш email..."
                    class="w-full min-h-10 border border-gray-300 bg-white rounded-md pl-4">
                @error('login')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="login" class="text-gray-900 font-medium">Телефон</label>
                <input type="tel" name="phone" placeholder="Введите ваш номер телефона..." maxlength="11"
                    min="0" class="w-full min-h-10 border border-gray-300 bg-white rounded-md pl-4">
                @error('phone')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="login" class="text-gray-900 font-medium">Пароль</label>
                <input type="password" name="password" placeholder="Введите ваш пароль..."
                    class="w-full min-h-10 border border-gray-300 bg-white rounded-md pl-4">
                @error('password')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="login" class="text-gray-900 font-medium">Повтор пароля</label>
                <input type="password" name="password_confirmed" placeholder="Введите ваш пароль..."
                    class="w-full min-h-10 border border-gray-300 bg-white rounded-md pl-4">
                @error('password')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit"
                class="w-full min-h-10 bg-indigo-600 text-white font-semibold rounded-md cursor-pointer">Зарегистрироваться</button>
        </form>
        <div class="flex justify-center mt-2">
            <span class="text-gray-500">Есть аккаунт?</span>
            <a href="{{ route('login.create') }}" class="pl-1 text-indigo-600 font-semibold">Войдите в систему</a>
        </div>
    </div>
</body>

</html>
