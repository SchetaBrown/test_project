<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Вход в систему</title>
</head>

<body>
    <h1>Вход в систему</h1>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" class="border" placeholder="Введите почту...">
            @error('email')
                <span class="text-[12px] text-red-600">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="password">Пароль</label>
            <input type="password" name="password" class="border" placeholder="Введите пароль...">
            @error('password')
                <span class="text-[12px] text-red-600">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Войти</button>
    </form>
    <div>
        <span>Нет аккаунта?</span>
        <a href="{{ route('register.create') }}">Перейти к регистрации</a>
    </div>
</body>

</html>
