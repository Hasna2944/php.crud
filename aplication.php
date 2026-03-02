<?php
$host = 'localhost';
$dbname = 'exercice_pdo';
$user = 'root';
$pass = 'Dohasna';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ajouter un utilisateur
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['NOM'], $_POST['email']) && !isset($_GET['update'])) {
        $NOM = $_POST['NOM'];
        $email = $_POST['email'];
        $stmt = $pdo->prepare("INSERT INTO exercice (NOM, email) VALUES (?, ?)");
        $stmt->execute([$NOM, $email]);
        header("Location: aplication.php?msg=ajoute");
        exit();
    }

    // Modifier un utilisateur (étape 2 : traitement)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['update'])) {
        $id = $_GET['update'];
        $NOM = $_POST['NOM'];
        $email = $_POST['email'];
        $stmt = $pdo->prepare("UPDATE exercice SET NOM = ?, email = ? WHERE id = ?");
        $stmt->execute([$NOM, $email, $id]);
        header("Location: aplication.php?msg=modifie");
        exit();
    }

    // Supprimer un utilisateur
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM exercice WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: aplication.php?msg=supprime");
        exit();
    }

    // Récupérer tous les exercice
    $stmt = $pdo->query("SELECT * FROM exercice ORDER BY id DESC");
    $exercice = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des exercice</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background-color: #f2f2f2; }
        .msg { color: green; }
    </style>
</head>
<body>
    <h2>Liste des exercice</h2>

    <?php if (isset($_GET['msg'])): ?>
        <p class="msg">
            <?php
                if ($_GET['msg'] == 'ajoute') echo "✅ Utilisateur ajouté.";
                if ($_GET['msg'] == 'supprime') echo "❌ Utilisateur supprimé.";
                if ($_GET['msg'] == 'modifie') echo "✏ Utilisateur modifié.";
            ?>
        </p>
    <?php endif; ?>

    <?php
    // Si on clique sur modifier (étape 1 : formulaire de modification)
    if (isset($_GET['edit'])):
        $id = $_GET['edit'];
        $stmt = $pdo->prepare("SELECT * FROM exercice WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user):
    ?>
        <h3>Modifier utilisateur</h3>
        <form method="POST" action="aplication.php?update=<?= $user['id'] ?>">
            NOM: <input type="text" name="NOM" value="<?= htmlspecialchars($user['NOM']) ?>" required>
            Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            <button type="submit">Modifier</button>
        </form>
        <br>
    <?php endif; endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>NOM</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($exercice as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['NOM']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
                <a href="aplication.php?edit=<?= $u['id'] ?>">Modifier</a> |
                <a href="aplication.php?delete=<?= $u['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="aplication.html"> Retour au formulaire</a>
</body>
</html>