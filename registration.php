<?php

require_once "config/database.php";

$errors = [];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(htmlspecialchars($_POST["name"]));
    $email = trim(htmlspecialchars($_POST["email"]));
    $password = ($_POST["password"]);
    $confirmed_password = ($_POST["confirmed_password"]);

    // var_dump($name, $email, $password, $confirmed_password);

    if (empty($name)) {
        $errors[] = "ERREUR !!! Vous n'avez pas renseigné votre nom !";
    }elseif (strlen($name) < 3) {
        $errors[] = "Erreur, 3 caractères minimum !";
    }elseif (strlen($name) > 55) {
        $errors[] = "Erreur, 55 caractères maximum !";
    }    
    var_dump($errors);
    if (empty($email)) {
        $errors[] = "ERREUR !!! Vous n'avez pas renseigné votre email !";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Votre adresse ne correspond au format mail classique";
    }

    if (empty($password)) {
        $errors[] = "ERREUR !!! Vous n'avez pas renseigné votre mot de passe";
    }elseif ( strlen($password) < 3) {
        $errors[] = "ERREUR !!! Vous mot de passe doit contenir minimum 3 caractères";
    }elseif ($password !== $confirmed_password ) {
        $errors[] = "Les mots de passe doivent être identiques!";
    }

    if (empty($errors)) {
        //logique de traitement en db
        $pdo = dbConnexion();


        //vérifier si l'adress mail est utilisé ou non
        $checkEmail = $pdo ->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail -> execute([$email]);
        //condition pour vérifier si on récupère qqch
        if ($checkEmail -> rowCount() > 0) {
            $errors[] = "Erreur , l'email est déjà utilisé";
        }else{
            //hachage mdp
            $hashPassword = password_hash($password, PASSWORD_DEFAULT);

            var_dump($hashPassword);

            //insertion des données en DB
            $insertUser = $pdo->prepare("
                INSERT INTO users (name, email, password) 
                VALUES (?, ?, ?)
                ");

            $insertUser->execute([$name, $email, $hashPassword]);

            $message = "super mega cool vous êtes enregistré $name";
        }
            
    }

        
        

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
                <?php
                foreach ($errors as $error) {
                    echo $error;
                }
                if(!empty($message)) {
                    echo $message;
                }
                    
                ?>
                <div>
                    <label for="name">Utilisateur</label>
                    <input id="name" name="name"type="text">
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email"type="email" required>
                </div>

                <div>
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password"type="password" required>
                </div>

                <div>
                    <label for="confirmed_password">Confirmez votre mot de passe</label>
                    <input id="confirmed_password" name="confirmed_password"type="password">
                </div>
                <div class="submit">
                    <input type="submit" value="S'inscrire">
                </div>

            </form>
        </section>
        
    </main>
    
</body>
</html>