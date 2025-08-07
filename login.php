<?php
// 1. traite les données
// 2. on vérifie si l'adresse existe
// 3. gestion des erreurs
// 4. si elle existe, on vérifie si le mdp est le bon 

require_once "config/database.php";
$errors = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim(htmlspecialchars($_POST["email"] ?? ''));
    $password = trim($_POST["password"] ?? '');
    var_dump($password);
    var_dump($email);

   $pdo = dbConnexion();
   if (empty($email) || empty($password)) {
        $errors[] = "Merci de remplir tous les champs.";
   }else{
       $checkEmail = $pdo ->prepare("SELECT * FROM users WHERE email = ?");
       $checkEmail->execute([$email]);
       $user = $checkEmail->fetch();
    //    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    //    var_dump($hashPassword);
    }

    if ($user) {
     var_dump($password); // mot de passe envoyé par le form
     var_dump($user['password']); // hash du mot de passe en base
        if (password_verify($password, $user["password"])) {
            $message = "Bienvenue {$user["name"]} !! Vous êtes connecté!";
        }else{
            $errors[] = "Vous avez saisi un mot de passe érroné";
        }
    }else{
        $errors[] = "Aucun compte ne correspond!";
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
        <section class="sign-in-form">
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
                    <label for="email">Adresse E-Mail</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div>
                    <label for="password"> Mot de passe</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div>
                    <input type="submit" value="Se Connecter">
                </div>
            </form>
        </section>
    </main>
    
</body>
</html>