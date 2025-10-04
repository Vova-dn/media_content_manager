<!DOCTYPE html>
<html>
<head>
    <title>Avtorization</title>
</head>
<body>
<div>
    <div>
        <form action="/log" method="POST">
            @csrf
            <input name="name" type="text">
            <input name="password" type="password">
            <button>Войти</button>
        </form>
    </div>
</div>
</body>
