<?php
if (isset($_POST['submit'])) {
    require_once('database.php');
    $link = mysqli_connect('localhost', 'root', 'kali', 'test');

    $username = $_POST['login'];
    $password = $_POST['password'];

    if (!$username || !$password) die ('Пожалуйста введите все значения!');

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($link, $sql);

    if (mysqli_num_rows($result) == 1) {
        setcookie("User", $username, time()+7200, "/");
        header('Location: profile.php');
        exit;
    } else {
        $error = "Не правильное имя или пароль";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Авторизация</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <form method="POST" action="login.php">
                    <div class="row form__reg">
                        <input class="form" type="text" name="login" placeholder="Login" required>
                    </div>
                    <div class="row form__reg">
                        <input class="form" type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn_red btn__reg" name="submit">Войти</button>
                </form>
                <?php if (isset($error)) echo "<p style='color:red;margin-top:10px;'>$error</p>"; ?>
            </div>
        </div>
    </div>
</body>
</html>
