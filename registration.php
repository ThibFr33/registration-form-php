<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    var_dump($_POST);
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmed_password = $_POST["confirmed_password"];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Document</title>
</head>
<body>
    <main>
        <section class="sign-up-form">
            <form action="" method="POST">
                <div>
                    <label for="name">Utilisateur</label>
                    <input id="name" name="name"type="text">
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email"type="text" required>
                </div>

                <div>
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password"type="password" required>
                </div>

                <div>
                    <label for="confirmed_password">Confirmez votre mot de passe</label>
                    <input id="confirmed_password" name="confirmed_password"type="password">
                </div>

                <input type="submit" value="S'inscrire">
                

            </form>
        </section>
        
    </main>
    
</body>
</html>