<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>WSpace</title>

</head>

<body>

    <header>

        <div id="header">
            <h1 id="nomsite">WSpace</h1>
            <img src="../assets/images/logosite.jpg" alt="Logo du site" class="logosite" id="logo">
        </div>

        <nav>

            <a href="../dashboard/index.php">
                Dashboard
            </a>

            |


            <a href="../publications/liste.php">
                Publications
            </a>

            |

            <a href="../profil/modifier.php">
                Profil
            </a>

            |

            <a href="../profil/suppression.php">
                Supprimer compte
            </a>

            |

            <a href="../authentification/deconnexion.php">
                Déconnexion
            </a>

        </nav>

        <hr>

    </header>