<?php
// On inclut le fichier de connexion qu'on vient de faire
require_once 'connexion.php';

$message = ""; // Pour afficher si ça a marché ou non

// On vérifie si l'utilisateur a cliqué sur le bouton "Enregistrer"
if (isset($_POST['enregistrer'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    // On vérifie que les champs ne sont pas vides
    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($telephone)) {
        try {
            // On prépare la requête SQL (C'est la sécurité !)
            $sql = "INSERT INTO contacts (nom, prenom, email, telephone) VALUES (:nom, :prenom, :email, :tel)";
            $requete = $pdo->prepare($sql);
            
            // On lie les données aux paramètres
            $requete->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':tel' => $telephone
            ]);

            $message = "Contact ajouté avec succès !";
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Ajouter un nouveau contact</h2>
    
    <p><?php echo $message; ?></p>

    <form method="POST" action="ajouter.php">
        <input type="text" name="nom" placeholder="Nom" required><br><br>
        <input type="text" name="prenom" placeholder="Prénom" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="text" name="telephone" placeholder="Téléphone" required><br><br>
        
        <button type="submit" name="enregistrer">Enregistrer le contact</button>
    </form>

    <br>
    <a href="index.php">Retour à la liste</a>
</body>
</html>