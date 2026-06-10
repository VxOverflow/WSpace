<?php

include "../config/connexion.php";
session_start();

$error = "";
$succes = "";

if (!isset($_SESSION["auth"])) {
    header("Location: ../auth/connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        empty($_POST["titre"]) ||
        empty($_POST["contenu"])
    ) {

        $error = "Veuillez remplir tous les champs";

    } else {

        $titre = strip_tags($_POST["titre"]);
        $contenu = strip_tags($_POST["contenu"]);

        $req = $bdd->prepare(
            "INSERT INTO publications
            (
                etudiant_id,
                titre,
                contenu
            )
            VALUES
            (
                :etudiant_id,
                :titre,
                :contenu
            )"
        );

        $res = $req->execute([
            "etudiant_id" => $_SESSION["user"]["id"],
            "titre" => $titre,
            "contenu" => $contenu
        ]);

        if ($res) {

            $succes =
            "Publication créée avec succès";

        } else {

            $error =
            "Erreur lors de la création de la publication";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Créer une publication</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<header>
    <?php include "../includes/header.php"; ?>
</header>
<h1>Nouvelle publication</h1>

<?php if(!empty($error)): ?>
    <p style="color:red">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<?php if(!empty($succes)): ?>
    <p style="color:green">
        <?php echo $succes; ?>
    </p>
<?php endif; ?>

<form action="" method="post">

    <label for="titre">
        Titre
    </label>

    <br>

    <input
        type="text"
        name="titre"
        id="titre"
        required
    >

    <br><br>

    <label for="contenu">
        Contenu
    </label>

    <br>

    <textarea
        name="contenu"
        id="contenu"
        rows="10"
        cols="60"
        required
    ></textarea>

    <br><br>

    <button type="submit">
        Publier
    </button>

</form>

<br>

<a href="liste.php">
    Voir toutes les publications
</a>
<footer>
    <?php include "../includes/footer.php"; ?>
</footer>
</body>

</html>