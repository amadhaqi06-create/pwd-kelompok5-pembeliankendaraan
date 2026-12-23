<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Melakukan input login</title>
</head>
<body>
    <h2>Masukan username dan password</h2>
    <form method="POST" action="#proses">    
        <label for="username">Username :</label>
        <input type="text" id="username" name="username" maxlength="15">
        <br>
        <label for="password">Password :</label>
        <input type="text" id="password" name="username" maxlength="15">
        <br>
        <button type="submit">Login</button>
    </form>
</body>
</html>