<!DOCTYPE html>
<html>
    <head>
        <title>Film Diary</title>
    </head>
    <body>
        <form method = "POST" action="/">
            @csrf
            <button type="submit" name="action" value="log_in">Войти</button>
            <button type="submit" name="action" value="sign_up">Зарегестрироваться</button>
        </form>
    </body>
</html>
