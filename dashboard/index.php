<?php
session_start();
if (!isset($_SESSION["auth"]) || $_SESSION["auth"] !== true) {
    header("Location: ../authentification/connexion.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header>
        <?php include "../includes/header.php"; ?>
    </header>

    <div id="header">
        <h1>Tableau de bord</h1>
        <p>Bienvenue sur votre tableau de bord, <?php echo $_SESSION["user"]["prenom"]; ?> !</p>
    </div>
    <br><br>
    <div id="infos">
        <h2>Informations personnelles</h2>
        <p><strong>Nom:</strong> <?php echo $_SESSION["user"]["nom"]; ?></p>
        <p><strong>Prenom:</strong> <?php echo $_SESSION["user"]["prenom"]; ?></p>
        <p><strong>Email:</strong> <?php echo $_SESSION["user"]["email"]; ?></p>
        <p><strong>Date d'inscription:</strong> <?php echo $_SESSION["user"]["date_creation"]; ?></p>
    </div>

    <br><br>

    <div id="menu">
        <h3>Menu</h3>
        <div id="profil">
            <ul>
                <li><a href="../profil/modifier.php" class="menu">Modifier mon profil</a></li>
                <li><a href="../profil/changer_mdp.php" class="menu">Changer mon mot de passe</a></li>
            </ul>
        </div>

        <div id="pub">
            <h3>Publications</h3>
            <ul>
                <li><a href="../publications/creer.php" class="menu">Ajouter une publication</a></li>
                <li><a href="../publications/liste.php" class="menu">Mes publications</a></li>
            </ul>
        </div>
    </div>
    <br><br>
    <div id="deconnexion">
        <a href="../authentification/deconnexion.php" class="menu">Se deconnecter</a>
    </div>

    <footer>
        <?php include "../includes/footer.php"; ?>
    </footer>
</body>

</html>