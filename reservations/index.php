<?php 
    require_once __DIR__ . '/../includes/functions.php';

    $pdo = db();

    $reservationModifier = null;

    if(isset($_GET['edit'])){
        $id = $_GET['edit'];

        $sqlEdit = 'SELECT * FROM reservation
            WHERE RESERVATION_ID = :id';

        $stmtEdit = $pdo->prepare($sqlEdit);

        $stmtEdit->execute([
                'id' => $id
        ]);

            $reservationModifier = $stmtEdit->fetch(PDO::FETCH_ASSOC);
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        
        if(isset($_POST['client_id'], $_POST['vehicule_id'], $_POST['date_debut'], $_POST['date_fin'], $_POST['statut'])
            && !empty($_POST['client_id'])
            && !empty($_POST['vehicule_id'])
            && !empty($_POST['date_debut'])
            && !empty($_POST['date_fin'])
            && !empty($_POST['statut'])){

            $clientId = $_POST['client_id'];
            $vehiculeId = $_POST['vehicule_id'];
            $dateDebut = $_POST['date_debut'];
            $dateFin = $_POST['date_fin'];
            $statut = $_POST['statut'];

            if($dateDebut >= $dateFin){
                $error = "La date de fin doit être après la date de début.";
            }
            else{

            if(isset($_POST['reservation_id']))
            {
                $reservationId = $_POST['reservation_id'];

                $sqlPrix = 'SELECT PRIX_JOUR_CENT FROM vehicule
                WHERE VEHICULE_ID = :vehicule_id';

                $stmtPrix = $pdo->prepare($sqlPrix);

                $stmtPrix->execute([
                'vehicule_id' => $vehiculeId
                ]);

                $prixJour = $stmtPrix->fetchColumn();

                $sqlCheck = 'SELECT COUNT(*) FROM reservation
                WHERE VEHICULE_ID = :vehicule_id
                AND DATE_DEBUT < :date_fin
                AND DATE_FIN > :date_debut
                AND STATUT != "annulee"
                AND RESERVATION_ID != :reservation_id';

                $stmtCheck = $pdo->prepare($sqlCheck);

                $stmtCheck->execute([
                'vehicule_id' => $vehiculeId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'reservation_id' => $reservationId
                ]);
                $reservationExiste = $stmtCheck->fetchColumn();
                if($reservationExiste > 0){
                    $error = "Ce véhicule est déjà réservé pendant cette période.";
                }
                else{

                $sqlUpdate = 'UPDATE reservation SET
                CLIENT_ID = :client_id,
                VEHICULE_ID = :vehicule_id,
                DATE_DEBUT = :date_debut,
                DATE_FIN = :date_fin,
                STATUT = :statut,
                PRIX_JOUR_CENT = :prix_jour_cent
                WHERE RESERVATION_ID = :reservation_id';

                $stmtUpdate = $pdo->prepare($sqlUpdate);

                $stmtUpdate->execute([
                'client_id' => $clientId,
                'vehicule_id' => $vehiculeId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'statut' => $statut,
                'prix_jour_cent' => $prixJour,
                'reservation_id' => $reservationId
                ]);
                redirect('index.php');
                }
            }
            else{
                $sqlCheck = 'SELECT count(*) FROM reservation
                WHERE VEHICULE_ID = :vehicule_id
                AND DATE_DEBUT < :date_fin
                AND DATE_FIN > :date_debut
                AND STATUT != "annulee"';
            
            $stmtCheck = $pdo->prepare($sqlCheck);

            $stmtCheck->execute([
                'vehicule_id' => $vehiculeId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin
            ]);

            $reservationExiste = $stmtCheck->fetchColumn();
            if($reservationExiste > 0){
                $error = "Ce vehicule est déja réservé pendant cette periode.";
            }
            else{
            $sqlPrix = 'SELECT PRIX_JOUR_CENT FROM vehicule
                WHERE VEHICULE_ID = :vehicule_id';
            
            $stmtPrix = $pdo->prepare($sqlPrix);

            $stmtPrix->execute([
                'vehicule_id' => $vehiculeId
            ]);

            $prixJour = $stmtPrix->fetchColumn();
            
            $sqlCreate = 'INSERT INTO reservation (
                CLIENT_ID,
                VEHICULE_ID,
                DATE_DEBUT,
                DATE_FIN,
                STATUT,
                PRIX_JOUR_CENT
            )
                VALUES(
                :client_id,
                :vehicule_id,
                :date_debut,
                :date_fin,
                :statut,
                :prix_jour_cent
                )';

            $stmtCreate = $pdo->prepare($sqlCreate);
            $stmtCreate->execute([
                'client_id' => $clientId,
                'vehicule_id' => $vehiculeId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'statut' => $statut,
                'prix_jour_cent' => $prixJour
            ]);
            }
            }
            }
        }
    }

    if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sqlDelete = 'DELETE FROM reservation
    WHERE RESERVATION_ID = :id';

    $stmtDelete = $pdo->prepare($sqlDelete);
    $stmtDelete->execute([
        'id' => $id
    ]);
        redirect('index.php');
    }

    $sqlClients = 'SELECT CLIENT_ID, NOM, PRENOM FROM client';

    $stmtClients = $pdo->query($sqlClients);

    $clients = $stmtClients->fetchAll(PDO::FETCH_ASSOC);

    $sql = 'SELECT 
        R.RESERVATION_ID,
        R.DATE_DEBUT,
        R.DATE_FIN,
        R.STATUT,
        C.NOM,
        C.PRENOM,
        V.MARQUE,
        V.MODELE
        FROM client C
        INNER JOIN reservation R
        ON C.CLIENT_ID = R.CLIENT_ID
        INNER JOIN vehicule V
        ON R.VEHICULE_ID = V.VEHICULE_ID
        ';

    $stmt = $pdo->query($sql);

    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sqlVehicules = 'SELECT VEHICULE_ID, MARQUE, MODELE, PRIX_JOUR_CENT FROM vehicule';

    $stmtVehicules = $pdo->query($sqlVehicules);

    $vehicules = $stmtVehicules->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations</title>
</head>
<body>
    <?php if(isset($error)) :?>
        <p> <?= e($error)?> </p>
        <?php endif; ?>
    <form method = "POST">
        <select name="client_id">
            <?php foreach($clients as $client): ?>
                <option value="<?= e($client['CLIENT_ID']); ?>"
                <?= $reservationModifier && $reservationModifier['CLIENT_ID'] == $client['CLIENT_ID'] ? 'selected' : ''; ?>>
                    <?= e($client['NOM']) . ' ' . e($client['PRENOM']) ?>
                </option>
                <?php endforeach; ?>
        </select><br>
        <select name = "vehicule_id">
            <?php foreach($vehicules as $vehicule):?>
                <option value="<?= e($vehicule['VEHICULE_ID']) ; ?>"
                <?= $reservationModifier && $reservationModifier['VEHICULE_ID'] == $vehicule['VEHICULE_ID'] ? 'selected' : ''; ?>>
                    <?= e($vehicule['MARQUE']) . ' ' . e($vehicule['MODELE']) . ' - ' . e($vehicule['PRIX_JOUR_CENT']) . ' centimes'; ?>
                </option>
                <?php endforeach; ?>
        </select>
        <label>Date début</label>
        <input type="date" name="date_debut" required value="<?= $reservationModifier ? e($reservationModifier['DATE_DEBUT']) : ''; ?>"></input>
        <label>Date fin</label>
        <input type="date" name="date_fin" required value="<?= $reservationModifier ? e($reservationModifier['DATE_FIN']) : ''; ?>"></input>
        <label>Statut</label>
        <select name="statut">
            <option value="en_attente"
                <?= $reservationModifier && $reservationModifier['STATUT'] == 'en_cours' ? 'selected' : ''; ?>>En attente</option>
            <option value="confirmee"
                <?= $reservationModifier && $reservationModifier['STATUT'] == 'terminee' ? 'selected' : ''; ?>>Confirmée</option>
            <option value="annulee"
                <?= $reservationModifier && $reservationModifier['STATUT'] == 'annulee' ? 'selected' : ''; ?>>Annulée</option>
        </select>
        <?php if($reservationModifier): ?>
            <input
                type="hidden"
                name="reservation_id"
                value="<?= e($reservationModifier['RESERVATION_ID']); ?>"
            >
        <?php endif; ?>
        <button type="submit"><?= $reservationModifier ? 'Modifier' : 'Ajouter'; ?></button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Réservation ID</th>
                <th>Client nom</th>
                <th>Client prenom</th>
                <th>Véhicule marque</th>
                <th>Modèle</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Statut</th>
                <th>Action modifier</th>
                <th>Action Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
            <tr>
                <td><?= e($reservation['RESERVATION_ID']); ?></td>
                <td><?= e($reservation['NOM']); ?></td>
                <td><?= e($reservation['PRENOM']); ?></td>
                <td><?= e($reservation['MARQUE']); ?></td>
                <td><?= e($reservation['MODELE']); ?></td>
                <td><?= e($reservation['DATE_DEBUT']); ?></td>
                <td><?= e($reservation['DATE_FIN']); ?></td>
                <td><?= e($reservation['STATUT']); ?></td>
                <td>
                    <a href="index.php?edit=<?= e($reservation['RESERVATION_ID']); ?>"> 
                        Modifier
                    </a>
                </td>
                <td>
                    <a href="index.php?delete=<?= e($reservation['RESERVATION_ID']); ?>" >
                        Supprimer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
</body>
</html>
