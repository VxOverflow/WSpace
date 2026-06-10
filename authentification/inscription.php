<?php
include "../config/connexion.php";
session_start();
$error = "";
$succes = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST["nom"]) || !isset($_POST["prenom"]) || !isset($_POST["email"]) || !isset($_POST["password"])) {
        $error = "Veuillez remplir tous les champs";
    } else {

        $nom = strip_tags($_POST["nom"]);
        $prenom = strip_tags($_POST["prenom"]);
        $email = strip_tags($_POST["email"]);

        /* Vérification de l'unicité de l'email */
        $req = $bdd->prepare("SELECT id FROM etudiants WHERE email = :email");
        $req->execute([
            "email" => $email
        ]);

        if ($req->fetch()) {
            $error = "Cette adresse email est déjà utilisée";
        } else {
            if ($_POST["password"] !== $_POST["password_confirm"]) {
                $error = "Les mots de passe ne correspondent pas";
            } else {
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

            $req = $bdd->prepare("INSERT INTO etudiants(nom, prenom, email, mot_de_passe) VALUES(:nom, :prenom, :email, :password)");
        $res = $req->execute(
            [
                "nom" => $nom,
                "prenom" => $prenom,
                "email" => $email,
                "password" => $password
            ]
        );
        if ($res) {
            $succes = " Inscription réussie";
            $_SESSION["success"] = $succes;
            header("Location: connexion.php");
            exit;
        } else {
            $error = " Inscription dans la base de données echouée. Veuillez reessayer !! ";
        }
            }
        }
        
    }
}



?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1>Page d'inscription </h1>

    <?php if (!empty($error)): ?>
        <p style="color:red" ;> <?php echo $error; ?></p>
    <?php endif ?>
    <form action="" method="post">
        <label for="nom">Nom</label>
        <input type="text" name="nom" placeholder="MAGENGO" required><br><br>

        <label for="prenom">Prenom</label>
        <input type="text" name="prenom" placeholder="Gutemberg" required><br><br>

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="exemple@gmail.com" required><br><br>

        <label for="password">Mot de passe</label>
        <input type="password" name="password" placeholder="" required><br><br>

        <label for="password">Confirmer le mot de passe</label>
        <input type="password" name="password_confirm" placeholder="Confirmer le mot de passe" required><br><br>

        <button type="submit">Envoyer</button>

    </form>
</body>

</html>