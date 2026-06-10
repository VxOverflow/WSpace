<?php
include "../config/connexion.php";

session_start();

$succes = "";
if (isset($_SESSION["success"])){
    $succes = $_SESSION["success"];
}else {

}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST["email"]) || !isset($_POST["password"])) {
        $error = "Veuillez remplir tous les champs";
    } else{
        $email = strip_tags($_POST["email"]);
        $password = $_POST["password"];
        
        $req = $bdd-> prepare("SELECT * FROM etudiants WHERE email= :email");
        $req->execute(["email" => $email]);
        $res = $req->fetch();

        if($res){
            if(password_verify($password, $res["mot_de_passe"])){
                $_SESSION["auth"]= true;
                $_SESSION["user"] = $res;
                header("Location: ../dashboard/index.php");
                
                exit;
            }else{
                $error= "Identifiant ou mot de passe incorrect";
            }
        }else{
            $error= "Identifiant ou mot de passe incorrect";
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
    <?php if (!empty($succes)): ?>
        <p style="color:green";> <?php echo $succes; ?></p>
        <?php unset ($_SESSION["success"]); ?>
    <?php endif ?>
    <?php if (!empty($error)): ?>
        <p style="color:red";> <?php echo $error; ?></p>
        <?php unset ($_SESSION["success"]); ?>
    <?php endif ?>
    <h1> Veuillez vous connecter </h1>
    <form action="" method="POST">

        <label for="identifiant ">Login</label>
        <input type="email" name="email">

        <label for="identifiant ">Mot de passe</label>
        <input type="password" name="password">
        <button type="submit">Connexion</button>
    </form>
</body>
</html>