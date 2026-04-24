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
        <header class="header">
            <div class="logo">
                <img src="images/123.jpg" alt="КИБЕРБЕЗ Logo" class="logo-img">
            </div>
            <h1 class="header-title">Информация обо мне!</h1>
        </header>

        <main class="main-content">
            <section class="bio-section">
                <p class="bio-text">
                    Перебиковский Кирилл Алексеевич,<br>
                    Стажер из МИРЭА!<br>
                    Прохожу стажировку под руководством Игоря и Ильдара.<br>
                    Школа магии и волшебства...<br>
                </p>
            </section>

            <aside class="profile-section">
                <img src="images/123.jpg" alt="Перебиковский Кирилл Алексеевич" class="profile-img">
                <p class="profile-caption">Перебиковский К.А.</p>
            </aside>
        </main>

        <section class="action-section">
            <button id="toggleImageBtn" class="action-btn">Click me</button>
            <div class="hidden-image-container" id="hiddenImageContainer">
                <img src="images/321.jpg" alt="Скрытая картинка" class="hidden-img">
            </div>
        </section>

        <div class="row">
            <div class="col-12">
                <h1 class="hello">
                    Привет, <?php echo isset($_COOKIE['User']) ? $_COOKIE['User'] : 'Гость'; ?>
                </h1>
            </div>
            <div class="col-12">
                <form method="POST" action="profile.php" enctype="multipart/form-data" name="upload">
                    <div class="row form__reg">
                        <input type="text" class="form" name="title" placeholder="Заголовок поста">
                    </div>
                    <div class="row form__reg">
                        <textarea name="text" class="form" cols="30" rows="10" placeholder="Введите текст вашего поста ..."></textarea>
                    </div>
                    <input type="file" name="file" /><br>
                    <button type="submit" class="btn_red btn__reg" name="submit">Сохранить пост</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>

</html>

<?php
require_once('database.php');

$link = mysqli_connect('localhost', 'root', 'kali', 'test');

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $main_text = $_POST['text'];

    if (!$title || !$main_text) die("Заполните все поля");

    $sql = "INSERT INTO posts (title, main_text) VALUES ('$title', '$main_text')";

    if(!mysqli_query($link, $sql)) die("Не удалось добавить пост");

    if(!empty($_FILES["file"]["name"]))
    {
        if (((@$_FILES["file"]["type"] == "image/gif") || (@$_FILES["file"]["type"] == "image/jpeg")
        || (@$_FILES["file"]["type"] == "image/jpg") || (@$_FILES["file"]["type"] == "image/pjpeg")
        || (@$_FILES["file"]["type"] == "image/x-png") || (@$_FILES["file"]["type"] == "image/png"))
        && (@$_FILES["file"]["size"] < 102400))
        {
            move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $_FILES["file"]["name"]);
            echo "Load in:  " . "upload/" . $_FILES["file"]["name"];
            
            // Сохраняем картинку в БД для привязки к посту
            $post_id = mysqli_insert_id($link);
            $image_path = "upload/" . $_FILES["file"]["name"];
            mysqli_query($link, "UPDATE posts SET image_path='$image_path' WHERE id=$post_id");
        }
        else
        {
            echo "upload failed!";
        }
    }
}
?>