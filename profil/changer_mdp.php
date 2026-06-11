<?php

include "../config/connexion.php";
session_start();

$error = "";
$succes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["ancien_password"]) ||
        !isset($_POST["nouveau_password"]) ||
        !isset($_POST["confirm_password"])
    ) {

        $error = "Veuillez remplir tous les champs";
    } else {

        $ancien_password = $_POST["ancien_password"];
        $nouveau_password = $_POST["nouveau_password"];
        $confirm_password = $_POST["confirm_password"];

        $req = $bdd->prepare(
            "SELECT mot_de_passe
            FROM etudiants
            WHERE email = :email"
        );
        print_r($_SESSION);

        $req->execute([
            "email" => $_SESSION["user"]["email"]
        ]);

        $user = $req->fetch();

        if (!$user) {

            $error = "Utilisateur introuvable";
        } else {

            if (
                !password_verify(
                    $ancien_password,
                    $user["mot_de_passe"]
                )
            ) {

                $error = "Ancien mot de passe incorrect";
            } else {

                if (
                    $nouveau_password !==
                    $confirm_password
                ) {

                    $error =
                        "Les nouveaux mots de passe ne correspondent pas";
                } else {

                    $password =
                        password_hash(
                            $nouveau_password,
                            PASSWORD_DEFAULT
                        );

                    $req = $bdd->prepare(
                        "UPDATE etudiants
                        SET mot_de_passe = :password
                        WHERE email = :email"
                    );

                    $res = $req->execute([
                        "password" => $password,
                        "email" => $_SESSION["user"]["email"]
                    ]);

                    if ($res) {

                        $succes =
                            "Mot de passe modifié avec succès";
                    } else {

                        $error =
                            "Erreur lors de la modification";
                    }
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
    <title>Changer mot de passe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <?php include "../includes/header.php"; ?>
    </header>

    <h1>Changer mon mot de passe</h1>

    <?php if (!empty($error)): ?>
    <p style="color:red">
        <?php echo $error; ?>
    </p>
    <?php endif; ?>

    <?php if (!empty($succes)): ?>
    <p style="color:green">
        <?php echo $succes; ?>
    </p>
    <?php endif; ?>

    <form action="" method="post">

        <label>Ancien mot de passe</label>
        <input type="password" name="ancien_password" required>
        <br><br>

        <label>Nouveau mot de passe</label>
        <input type="password" name="nouveau_password" required>
        <br><br>

        <label>Confirmer le nouveau mot de passe</label>
        <input type="password" name="confirm_password" required>
        <br><br>

        <button type="submit">
            Modifier
        </button>

    </form>
    <a href="../dashboard/index.php" class="menu">Retour au profil</a>

    <footer>
        <?php include "../includes/footer.php"; ?>
    </footer>
</body>

</html>