<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formation</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="carte">
        <h1>Questionnaire de formation</h1>
        <p>Entrer les informations de vos connaissances en HTML</p>
        <form action="traitement.php" method="post">
            <label for="prenom">1. Quel est votre prénom ?</label>
            <input type="text" name="prenom" id="prenom" required>
            <label for="ville">2. Dans quel ville habitez vous ?</label>
            <input type="text" name="ville" id="ville" required>
            <label for="niveau">3. Niveau de connaissance</label>
            <select name="niveau" id="niveau">
                <option value="Debutant">Débutant</option>
                <option value="Intermediaire">Intermédiaire</option>
                <option value="Avance">Avancé</option>
            </select>
            <label for="attente">4. Qu'attenez vous de cette formation ?</label>
            <textarea name="attente" id="attente" rows="6"></textarea>
            <button type="submit" >Envoyer</button>
        </form>
    </main>
</body>
</html>