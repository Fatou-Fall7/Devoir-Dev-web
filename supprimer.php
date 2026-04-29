<?php
// 1. On se connecte à la base
require_once 'connexion.php';

// 2. On vérifie si l'ID est bien présent dans l'URL
if (isset($_GET['id'])) {
    $id_a_supprimer = $_GET['id'];

    try {
        // 3. On prépare la requête de suppression
        $sql = "DELETE FROM contacts WHERE id = :id";
        $requete = $pdo->prepare($sql);
        
        // 4. On exécute avec l'ID récupéré
        $requete->execute([':id' => $id_a_supprimer]);

        // 5. Une fois fini, on retourne à l'accueil pour voir le résultat
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    // Si on arrive ici sans ID, on retourne juste à l'accueil
    header("Location: index.php");
    exit();
}
?>