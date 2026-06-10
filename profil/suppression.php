<?php

include "../config/connexion.php";
session_start();

$error = "";
$succes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["password"])) {

        $error = "Veuillez saisir votre mot de passe";

    } else {

        $password = $_POST["password"];

        $req = $bdd->prepare(
            "SELECT mot_de_passe
            FROM etudiants
            WHERE id = :id"
        );

        $req->execute([
            "id" => $_SESSION["user"]["id"]
        ]);

        $user = $req->fetch();

        if (!$user) {

            $error = "Utilisateur introuvable";

        } else {

            if (
                !password_verify(
                    $password,
                    $user["mot_de_passe"]
                )
            ) {

                $error = "Mot de passe incorrect";

            } else {

                $req = $bdd->prepare(
                    "DELETE FROM etudiants
                    WHERE id = :id"
                );

                $res = $req->execute([
                    "id" => $_SESSION["user"]["id"]
                ]);

                if ($res) {

                    session_unset();
                    session_destroy();

                    header("Location: ../auth/connexion.php");
                    exit();

                } else {

                    $error =
                    "Erreur lors de la suppression du compte";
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
    <title>Supprimer mon compte</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<header>
    <?php include "../includes/header.php"; ?>
</header>
<h1>Suppression du compte</h1>

<p style="color:red;">
    Attention ! Cette action est irréversible.
</p>

<?php if(!empty($error)): ?>
    <p style="color:red">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<form action="" method="post">

    <label>
        Saisissez votre mot de passe pour confirmer
    </label>

    <br><br>

    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <button
        type="submit"
        onclick="return confirm('Voulez-vous vraiment supprimer votre compte ?')"
    >
        Supprimer définitivement mon compte
    </button>

</form>

<br>

<a href="../dashboard/index.php">
    Annuler
</a>
<footer>
    <?php include "../includes/footer.php"; ?>
</footer>
</body>
</html>