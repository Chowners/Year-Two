<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <h1>Log In</h1>
    <form action="login-action.php" method="POST">
        <label for="email" class="form-label">Email address</label><br>    
        <input id="email" name="email" type="email" class="form-control"></input><br><br>

        <label for="password" class="form-label">Password</label><br>    
        <input id="password" name="password" type="password" class="form-control"></input><br>

        <br><button type="submit" class="btn btn-primary">Login</button>
    </form>
</body>
</html>