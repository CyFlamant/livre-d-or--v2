<?php
include ("livre.html");
if (empty ($_POST["nom"]) || empty ($_POST["email"]) || empty ($_POST["message"])) echo '<br><div class = "centered"> Veuillez remplir tous les champs !</span>';
else traiterMessage($_POST);

function traiterMessage($donnees) {
    $fichier = fopen("livre.txt", "r");
    if (($tailleFichier = (filesize("livre.txt"))) == 0) $tailleFichier = 1;
    $messagesPrcdts = fread($fichier, $tailleFichier);
    fclose($fichier);
    $dateJour = date("d/m/y");
    foreach ($donnees as $cle => $valeur) {
        $donnees[$cle] = str_replace('\\', "", $valeur);
    }
    print_r ($donnees);
    $message = '<newmsg><table><th class = "pseudo">' . $_POST["nom"] . '</th><th></th><th class = "email">' . $_POST["email"] . '</th><tr><td colspan="3" class = "message">' . $_POST["message"] . '</td></tr><tr><td colspan ="3" class = date>' . $dateJour . '</td></tr></table><br></newmsg>';
    $fichier = fopen("livre.txt", "w");
    fwrite($fichier, $message);
    fwrite($fichier, $messagesPrcdts);
    fclose($fichier);
    header("location: livre.php");
    
}
?>