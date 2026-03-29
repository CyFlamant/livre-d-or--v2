<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel = "stylesheet" href = "style.css">
</head>
<body>
    <div class = "centered">
        <h1>Le Livre d'Or</h1>
        <a href = "livre.html">Accueil</a>
        <br><br>
        <?php
        $fichier = fopen ("livre.txt", "r");
        if (($tailleFichier = filesize("livre.txt")) == 0) echo 'Aucun message dans le Livre d\'Or';
        else {
            $messages = fread ($fichier, $tailleFichier); 
            $nbMessages = substr_count($messages, '<newmsg>');
            echo '<div class = "nbMessages">Nombre de messages : ' . $nbMessages . '</div><br>' . $messages;
        }
        ?>
</body>
</html>