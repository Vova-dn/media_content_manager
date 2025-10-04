<!DOCTYPE html>
<html>
    <head>
        <title>constructor</title>
    </head>
    <body>
        <div>
            <form action="/home" method="POST" enctype="multipart/form-data">
                @csrf
                <input id="name" name="name" type="text" placeholder="Name...">
                <input id="photo" name="photo" type="file">
                <input name="description" type="text">
                <button>Сохранить</button>
            </form>
        </div>
    </body>
</html>
