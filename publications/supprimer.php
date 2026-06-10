<?php

include "../config/connexion.php";
session_start();

$error = "";

if (!isset($_GET["id"])) {
    die("Publication introuvable");
}

$id = $_GET["id"];

$req = $bdd->prepare(
    "SELECT *
    FROM publications
    WHERE id = :id
    AND etudiant_id = :etudiant_id"
);

$req->execute([
    "id" => $id,
    "etudiant_id" => $_SESSION["user"]["id"]
]);

$publication = $req->fetch();

if (!$publication) {
    die("Accès interdit");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $req = $bdd->prepare(
        "DELETE FROM publications
        WHERE id = :id"
    );

    $res = $req->execute([
        "id" => $id
    ]);

    if ($res) {

        header("Location: liste.php");
        exit();

    } else {

        $error =
        "Erreur lors de la suppression";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Supprimer publication</title>
</head>

<body>
<header>
    <?php include "../includes/header.php"; ?>
</header>
<h1>Suppression de publication</h1>

<p>
Êtes-vous sûr de vouloir supprimer cette publication ?
</p>

<h3>
<?php echo htmlentities($publication["titre"]); ?>
</h3>

<?php if(!empty($error)): ?>
<p style="color:red">
    <?php echo $error; ?>
</p>
<?php endif; ?>

<form method="post">

<button
type="submit"
onclick="return confirm('Confirmer la suppression ?')">
Supprimer
</button>

</form>

<br>

<a href="liste.php">
Annuler
</a>
<footer>
    <?php include "../includes/footer.php"; ?>
</footer>
</body>

</html>