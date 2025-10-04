<!DOCTYPE html>
<html>
    <head>
        <title>Avtorization</title>
    </head>
    <body>
      <div>
          <div>
              <form action="/confirm" method="POST">
                  @csrf
                  <input name="name" type="text">
                  <input name="email" type="email">
                  <input name="password" type="password">
                  <button>Зарегестрироваться</button>
              </form>
          </div>
      </div>
    </body>
