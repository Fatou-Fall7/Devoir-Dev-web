<?php
require_once 'connexion.php';

// 1. On récupère le contact pour pré-remplir le formulaire
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        die("Contact introuvable !");
    }
}

// 2. Si on a cliqué sur le bouton "Enregistrer les modifications"
if (isset($_POST['modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    try {
        $sql = "UPDATE contacts SET nom = :nom, prenom = :prenom, email = :email, telephone = :tel WHERE id = :id";
        $requete = $pdo->prepare($sql);
        $requete->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':tel' => $telephone,
            ':id' => $id
        ]);

        header("Location: index.php"); // On retourne à l'accueil
        exit();
    } catch (PDOException $e) {
        echo "Erreur lors de la modification : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un contact</title>
</head>
<body>
    <h2>Modifier les informations</h2>

    <form method="POST">
        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?php echo $contact['nom']; ?>" required><br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" value="<?php echo $contact['prenom']; ?>" required><br><br>

        <label>Email :</label><br>
        <input type="email" name="email" value="<?php echo $contact['email']; ?>" required><br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone" value="<?php echo $contact['telephone']; ?>" required><br><br>

        <button type="submit" name="modifier">Enregistrer les modifications</button>
    </form>
    
    <br>
    <a href="index.php">Annuler</a>
</body>
</html>