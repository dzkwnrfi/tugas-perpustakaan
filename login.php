<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <form action="proses_login.php" method="post">
        <label for="">Username</label>
        <input type="text" name="username" autofocus>

        <label for="">Password</label>
        <input type="password" name="password" required>
        
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>