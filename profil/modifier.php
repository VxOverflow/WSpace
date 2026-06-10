<?php

include "../config/connexion.php";
session_start();

$error = "";
$succes = "";

$req = $bdd->prepare(
    "SELECT *
    FROM etudiants
    WHERE id = :id"
);

$req->execute([
    "id" => $_SESSION["user"]["id"]
]);

$user = $req->fetch();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $champ = $_POST["champ"];
    $valeur = strip_tags($_POST["valeur"]);

    if (empty($valeur)) {

        $error = "Le champ ne peut pas être vide";

    } else {

        if (
            $champ === "nom" ||
            $champ === "prenom" ||
            $champ === "email"
        ) {

            if ($champ === "email") {

                $verif = $bdd->prepare(
                    "SELECT id
                    FROM etudiants
                    WHERE email = :email
                    AND id != :id"
                );

                $verif->execute([
                    "email" => $valeur,
                    "id" => $_SESSION["user"]["id"]
                ]);

                if ($verif->fetch()) {

                    $error =
                    "Cette adresse email est déjà utilisée";

                }
            }

            if (empty($error)) {

                $sql = $bdd->prepare(
                    "UPDATE etudiants
                    SET $champ = :valeur
                    WHERE id = :id"
                );

                $res = $sql->execute([
                    "valeur" => $valeur,
                    "id" => $_SESSION["user"]["id"]
                ]);

                if ($res) {

                    $_SESSION["user"][$champ] = $valeur;

                    $succes =
                    ucfirst($champ)
                    ." modifié avec succès";

                    $req->execute([
                        "id" => $_SESSION["user"]["id"]
                    ]);

                    $user = $req->fetch();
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
<title>Modifier profil</title>

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>
<header>
    <?php include "../includes/header.php"; ?>
</header>

<h1>Mon Profil</h1>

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

<table border="1" cellpadding="10">

<tr>
    <th>Champ</th>
    <th>Valeur</th>
    <th>Action</th>
</tr>

<tr>

<td>Nom</td>

<td>

<?php if(isset($_GET["edit"]) && $_GET["edit"]=="nom"): ?>

<form method="post">

<input
type="hidden"
name="champ"
value="nom">

<input
type="text"
name="valeur"
value="<?php echo $user["nom"]; ?>">

<button type="submit">
Enregistrer
</button>

</form>

<?php else: ?>

<?php echo htmlentities($user["nom"]); ?>

<?php endif; ?>

</td>

<td>
<a href="?edit=nom">
<i class="fa-solid fa-pen"></i>
</a>
</td>

</tr>

<tr>

<td>Prénom</td>

<td>

<?php if(isset($_GET["edit"]) && $_GET["edit"]=="prenom"): ?>

<form method="post">

<input
type="hidden"
name="champ"
value="prenom">

<input
type="text"
name="valeur"
value="<?php echo $user["prenom"]; ?>">

<button type="submit">
Enregistrer
</button>

</form>

<?php else: ?>

<?php echo htmlentities($user["prenom"]); ?>

<?php endif; ?>

</td>

<td>
<a href="?edit=prenom">
<i class="fa-solid fa-pen"></i>
</a>
</td>

</tr>

<tr>

<td>Email</td>

<td>

<?php if(isset($_GET["edit"]) && $_GET["edit"]=="email"): ?>

<form method="post">

<input
type="hidden"
name="champ"
value="email">

<input
type="email"
name="valeur"
value="<?php echo $user["email"]; ?>">

<button type="submit">
Enregistrer
</button>

</form>

<?php else: ?>

<?php echo htmlentities($user["email"]); ?>

<?php endif; ?>

</td>

<td>
<a href="?edit=email">
<i class="fa-solid fa-pen"></i>
</a>
</td>

</tr>

</table>
<a href="../dashboard/index.php">Retour au dashboard</a>
<footer>
    <?php include "../includes/footer.php"; ?>
</footer>
</body>
</html>