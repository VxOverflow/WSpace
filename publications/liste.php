<?php

include "../config/connexion.php";
session_start();

$req = $bdd->query(
    "SELECT
    publications.*,
    etudiants.nom,
    etudiants.prenom

    FROM publications

    INNER JOIN etudiants

    ON publications.etudiant_id = etudiants.id

    ORDER BY publications.date_creation DESC"
);

$publications = $req->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des publications</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <?php include "../includes/header.php"; ?>
    </header>
    <h1>Publications</h1>

    <?php foreach ($publications as $publication): ?>

    <div style="border:1px solid black; padding:15px; margin-bottom:15px;">

        <h2>
            <?php echo htmlentities($publication["titre"]); ?>
        </h2>

        <p>
            <?php echo nl2br(
                    htmlentities($publication["contenu"])
                ); ?>
        </p>

        <small>
            Publié par
            <?php echo htmlentities($publication["prenom"]); ?>
            <?php echo htmlentities($publication["nom"]); ?>
        </small>

        <br><br>

        <?php if (
                isset($_SESSION["user"])
                &&
                $publication["etudiant_id"]
                ==
                $_SESSION["user"]["id"]
            ): ?>

        <a href="modifier.php?id=<?php echo $publication["id"]; ?>">
            Modifier
        </a>

        |

        <a href="supprimer.php?id=<?php echo $publication["id"]; ?>">
            Supprimer
        </a>

        <?php endif; ?>

    </div>

    <?php endforeach; ?>
    <a href="creer.php" class="menu">Publier</a>
    <footer>
        <?php include "../includes/footer.php"; ?>
    </footer>
</body>

</html>