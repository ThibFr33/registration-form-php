<?php





// fonction qui crée et renvoie une connxion à la db
function dbConnexion() {

    $host ="localhost";

    $dbname = "users_db";
    // id de connexion
    $username = "root";
    //mdp de connexion
    $password = "";
    //port
    $port = 3306;
    //encodage
    $charset = "utf8mb4";

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port";
        $pdo = new PDO($dsn, $username, $password);
        $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo -> setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        var_dump($pdo);
        return $pdo;

    } catch (PDOException $e) {
        die("Erreur durant la co a la db: " . $e->getMessage());

    }
}
dbConnexion();




