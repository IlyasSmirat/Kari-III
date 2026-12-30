
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../classes/Client.php';

$pdo = db();

$errors = [];

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['nom'], $_POST['prenom'], $_POST['telephone'])
) {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];

    if (empty($errors)) {
        
        if (empty($prenom)) {
            $errors[] = "Le prénom est obligatoire.";
        }

        if (!empty($prenom) && (strlen($prenom) < 2 || strlen($prenom) > 40)) {
            $errors[] = "Prénom invalide.";
        }

        try{
            if(isset($_POST['client_id']))
            {

                $client = new Client(
                    $nom,
                    $prenom,
                    $telephone,
                    (int) $_POST['client_id']
                );

                $sql = 'UPDATE client SET NOM = :nom, PRENOM = :prenom, TELEPHONE = :telephone
                    WHERE client_id = :id';
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'nom' => $client->getNom(),
                    'prenom' => $client->getPrenom(),
                    'telephone' => $client->getTelephone(),
                    'id' => (int) $_POST['client_id']
                ]);

                echo '<p class="successMessage">Client modifier avec succes.</p>';
            }
            else{

            $client = new Client($nom, $prenom, $telephone);

            $sql = 'INSERT INTO client (NOM, PRENOM, TELEPHONE)
                VALUES (:nom, :prenom, :telephone)';
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'nom' => $client->getNom(),
                    'prenom' => $client->getPrenom(),
                    'telephone' => $client->getTelephone()
                ]);

                $id = $pdo->lastInsertId();

                echo '<p class = "successMessage">Client ajouté avec ID : </p>' . e($id);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Une erreur est survenue.";
        } catch(InvalidArgumentException $e){
            $errors[] = $e->getMessage();
        }

    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];
    
    $sql = 'SELECT COUNT(*) FROM reservation WHERE client_id = :id';
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        'id' => $id
    ]);
    $reservationCount = $stmt->fetchColumn();
    if ($reservationCount > 0){
        $errors[] = "Impossible de supprimer ce client car il possède des réservations.";
    }
    else{
        $sql = 'DELETE FROM CLIENT WHERE client_id = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
        echo '<p class="successMessage">Client supprimé avec succès.</p>';
    }
}

$sql = "SELECT * FROM client ORDER BY CLIENT_ID DESC";

$stmt = $pdo->query($sql);

$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$clients = [];

foreach($lignes as $ligne){
    $clients[] = new Client (
        $ligne['NOM'],
        $ligne['PRENOM'],
        $ligne['TELEPHONE'],
        (int) $ligne['CLIENT_ID']
    );
}

$clientToEdit = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $sql = "SELECT * FROM client WHERE CLIENT_ID = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    $clientToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel = "stylesheet" href="../assets/css/styles.css">
    <title>Ajouter un client</title>
</head>
<body>

    <header>
        <h2 id="client-logo">🚗 Kari</h2>
        <nav id="nav-container">
            <a id="Acceuil-nav">Acceuil</a>
            <a id="Clients-nav">Clients</a>
            <a id="Véhicules-nav">Véhicules</a>
            <a id="Réservations-nav">Réservations</a>
            <a id="Paiements-nav">Paiements</a>
            <a id="Entretiens-nav">Entretiens</a>
        </nav>
    </header>
    <form id="form" method="POST" action="">
        <h1 id="client-title">Insertion des clients</h1>
        <?php foreach ($errors as $error): ?>
        <p class ="error-message"><?= e($error) ?></p>
        <?php endforeach; ?>
        <label class="labels">Nom :</label>
        <input class="inputs"type="text" name="nom" value="<?= e($nom ?? ($clientToEdit['NOM'] ?? '')) ?>">

        <label class="labels">Prénom :</label>
        <input class="inputs" type="text" name="prenom" value="<?= e($prenom ?? ($clientToEdit['PRENOM'] ?? ''))?>">

        <label class="labels">Téléphone :</label>
        <input class="inputs" type="text" name="telephone" value="<?= e($telephone ?? ($clientToEdit['TELEPHONE'] ?? ''))?>">

        <button type="submit">Ajouter</button>
            <?php if ($clientToEdit): ?>
                <input type="hidden" name="client_id"
                       value="<?= e($clientToEdit['CLIENT_ID']) ?>">
            <?php endif; ?>
    </form>
    
    <h2 id="liste-title">Liste des clients</h2>
    <table id="client-table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
            </tr>
        </thead>

        <tbody id = "table">

            <?php foreach ($clients as $client): ?>

                <tr>
                    <td><?= e($client->getId()) ?></td>
                    <td><?= e($client->getNom()) ?></td>
                    <td><?= e($client->getPrenom()) ?></td>
                    <td><?= e($client->getTelephone()) ?></td>
                    <td>
                        <a href="index.php?edit=<?= e($client->getId()) ?>">
                            <button id="button-modifier" type="button">Modifier</button>
                        </a>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="delete_id" value="<?= e($client->getId()) ?>">
                            <button id="button-supprimer" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>
</body>
</html>