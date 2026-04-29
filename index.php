<?php
// 1. On se connecte à la base de données
require_once 'connexion.php';

try {
    // 2. On prépare la requête pour tout récupérer (SELECT *)
    // On veut les afficher par ordre alphabétique sur le nom
    $sql = "SELECT * FROM contacts ORDER BY nom ASC";
    $requete = $pdo->query($sql);
    
    // 3. On récupère tous les résultats dans une variable
    $contacts = $requete->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Contacts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gestion de mes Contacts</h1>

    <a href="ajouter.php" style="padding: 10px; background: #28a745; color: white; text-decoration: none;">+ Ajouter un contact</a>
    
    <br><br>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <tr style="background: #f2f2f2;">
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>

        <?php if (count($contacts) > 0): ?>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?php echo $c['nom']; ?></td>
                    <td><?php echo $c['prenom']; ?></td>
                    <td><?php echo $c['email']; ?></td>
                    <td><?php echo $c['telephone']; ?></td>
                    <td>
                        <a href="modifier.php?id=<?php echo $c['id']; ?>">Modifier</a> | 
                        <a href="supprimer.php?id=<?php echo $c['id']; ?>" onclick="return confirm('Es-tu sûr ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center;">Aucun contact trouvé.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>