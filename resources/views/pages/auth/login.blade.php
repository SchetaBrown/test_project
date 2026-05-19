<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="" method="POST">
        @csrf
        @method('POST')
        <div class="flex flex-col gap-1">
            <label for="">Email</label>
            <input type="text" name="email">
        </div>
        <div class="flex flex-col gap-1">
            <label for="">Пароль</label>
            <input type="password" name="password">
        </div>
        <button type="submit">Войти</button>
    </form>
</body>

</html>
