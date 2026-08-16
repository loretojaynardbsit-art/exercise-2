<?php
$name = "Jaynard Loreto";
$year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Personal Profile</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>My Personal Profile</h1>
        <p>Welcome to my webpage!</p>
    </header>

    <main>

        <section class="profile">
            <img src="213211.jpg" alt="My Profile Picture">

            <h2>Hello! I'm <?php echo $name; ?></h2>

            <p>
                I am a 3rd yr BSIT student learning web development.
                This is my Exercise #2 using PHP, HTML, CSS, and JavaScript.
            </p>

            <button onclick="showMessage()">
                Click Me
            </button>

            <p id="message"></p>
        </section>

        <section class="about">
            <h2>About Me</h2>

            <p>
                I enjoy learning new things and creating websites.
                My goal is to improve my programming and web development skills.
            </p>

            <h3>My Hobbies</h3>

            <ul>
                <li>Playing mobile games</li>
                <li>Watching movies</li>
                <li>Listening to music</li>
                <li>Learning programming</li>
            </ul>

            <h3>My Skills</h3>

            <ul>
                <li>HTML</li>
                <li>CSS</li>
                <li>JavaScript</li>
                <li>PHP</li>
            </ul>
        </section>

    </main>

    <footer>
    <p>&copy; <?= $year; ?> My Personal Profile</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>