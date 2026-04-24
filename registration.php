<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Информация обо мне</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Регистрация</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <form method="POST" action="registration.php">
                    <div class="row form__reg">
                        <input class="form" type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="row form__reg">
                        <input class="form" type="text" name="login" placeholder="Login" required>
                    </div>
                    <div class="row form__reg">
                        <input class="form" type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn_red btn__reg" name="submit">Продолжить</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<?php
require_once('database.php');

$link = mysqli_connect('localhost', 'root', 'kali', 'test');

if (isset($_POST['submit'])) {
  $email = $_POST['email'];
  $username = $_POST['login'];
  $password = $_POST['password'];

  if (!$email || !$username || !$password) die ('Пожалуйста введите все значения!');

  $sql = "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$password')";

  if(!mysqli_query($link, $sql)) {
    echo "Не удалось добавить пользователя";
  } else {
    setcookie("User", $username, time()+7200, "/");
    header('Location: profile.php');
    exit;
  }
}
?>