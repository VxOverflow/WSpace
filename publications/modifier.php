<?php

include "../config/connexion.php";
session_start();

$error = "";
$succes = "";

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

    if (
        empty($_POST["titre"])
        ||
        empty($_POST["contenu"])
    ) {

        $error = "Veuillez remplir tous les champs";

    } else {

        $titre = strip_tags($_POST["titre"]);
        $contenu = strip_tags($_POST["contenu"]);

        $req = $bdd->prepare(
            "UPDATE publications

            SET
            titre = :titre,
            contenu = :contenu

            WHERE id = :id"
        );

        $res = $req->execute([
            "titre" => $titre,
            "contenu" => $contenu,
            "id" => $id
        ]);

        if ($res) {

            $succes =
            "Publication modifiée avec succès";

        } else {

            $error =
            "Erreur lors de la modification";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Modifier publication</title>
</head>

<body>
<header>
    <?php include "../includes/header.php"; ?>
</header>

<h1>Modifier la publication</h1>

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

<form method="post">

<label>Titre</label>

<input
type="text"
name="titre"
value="<?php echo htmlentities($publication["titre"]); ?>"
required>

<br><br>

<label>Contenu</label>

<textarea
name="contenu"
rows="8"
required><?php echo htmlentities($publication["contenu"]); ?></textarea>

<br><br>

<button type="submit">
Modifier
</button>

</form>
<footer>
    <?php include "../includes/footer.php"; ?>  
</footer>
</body>

</html>