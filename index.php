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
        <div class="col-12 index">
            <?php
            if (!isset($_COOKIE['User'])) {
                ?>
                <h1>Авторизуйтесь!</h1>
                <a href="/registration.php" class="auth-btn">Зарегистрируйтесь</a> или 
                <a href="/login.php" class="auth-btn">войдите</a>, чтобы просматривать контент
                <?php
            } else {
                ?>
                <h1>Страница постов!</h1>
                <?php
                $link = mysqli_connect('localhost', 'root', 'kali', 'test');
                
                $sql = "SELECT * FROM posts";
                $res = mysqli_query($link, $sql);
                
                if (mysqli_num_rows($res) >  0) {
                    while ($post = mysqli_fetch_array($res)) {
                        echo "<a href='/posts.php?id=" . $post["id"] . "'>" . $post['title'] . "</a><br>";
                    }
                } else {
                    echo "Записей пока нет";
                }
            }
            ?>
        </div>
    </div>
</div>
</body>

</html>