<?php

require_once __DIR__ . '/../includes/functions.php';

$pdo = db();

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(
        isset($_POST['reservation_id'], $_POST['montant_cent'], $_POST['date_paiement'], $_POST['mode'])
        && !empty($_POST['reservation_id'])
        && !empty($_POST['montant_cent'])
        && !empty($_POST['date_paiement'])
        && !empty($_POST['mode'])
    ){

        $reservationId = $_POST['reservation_id'];
        $montant = $_POST['montant_cent'];
        $datePaiement = $_POST['date_paiement'];
        $mode = $_POST['mode'];

        $reservationId = filter_var($reservationId, FILTER_VALIDATE_INT);
        $montant = filter_var($montant, FILTER_VALIDATE_INT);

        $errors = [];

        if($reservationId === false || $reservationId <= 0){
            $errors[] = 'Réservation invalide.';
        }

        if($montant === false || $montant <= 0){
            $errors[] = 'Le montant doit être un entier positif.';
        }

        $dateParts = explode('-', $datePaiement);

        if(
            count($dateParts) !== 3 ||
            !checkdate(
            (int) $dateParts[1],
            (int) $dateParts[2],
            (int) $dateParts[0]
            )
        ){
            $errors[] = 'Date de paiement invalide.';
        }

        if(!in_array($mode, ['especes', 'carte', 'virement'], true)){
            $errors[] = 'Mode de paiement invalide.';
        }

        $sqlReservation = 'SELECT RESERVATION_ID
                   FROM reservation
                   WHERE RESERVATION_ID = :id';

        $stmtReservation = $pdo->prepare($sqlReservation);

        $stmtReservation->execute([
            'id' => $reservationId
        ]);

        $var123 = $stmtReservation->fetchAll(PDO::FETCH_ASSOC);

        if(!$stmtReservation->fetch(PDO::FETCH_ASSOC)){
            $errors[] = 'Cette réservation n existe pas.';
        }
        $sqlTotal = 'SELECT
                PRIX_JOUR_CENT,
                DATEDIFF(DATE_FIN, DATE_DEBUT) AS NB_JOURS
             FROM reservation
             WHERE RESERVATION_ID = :id';

        $stmtTotal = $pdo->prepare($sqlTotal);

        $stmtTotal->execute([
            'id' => $reservationId
        ]);

        $reservation = $stmtTotal->fetch(PDO::FETCH_ASSOC);

        $totalReservation = $reservation['PRIX_JOUR_CENT'] * $reservation['NB_JOURS'];
    }

}

$sql = 'SELECT
            P.PAIEMENT_ID,
            P.MONTANT_CENT,
            P.DATE_PAIEMENT,
            P.MODE,
            P.REF_CAHIER,
            R.RESERVATION_ID,
            C.NOM,
            C.PRENOM
        FROM paiement P
        INNER JOIN reservation R
            ON P.RESERVATION_ID = R.RESERVATION_ID
        INNER JOIN client C
            ON R.CLIENT_ID = C.CLIENT_ID';

$stmt = $pdo->prepare($sql);

$stmt->execute();

$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sqlReservations = 'SELECT RESERVATION_ID FROM reservation';

$stmtReservations = $pdo->prepare($sqlReservations);

$stmtReservations->execute();

$reservations = $stmtReservations->fetchAll(PDO::FETCH_ASSOC);

?>

<h1>Gestion des paiements</h1>

<h2>Ajouter un paiement</h2>

<?php foreach($var123 as $minivar): ?>
    <p><?= $minivar['RESERVATION_ID'] ?></p>
    <?php endforeach; ?>
<form method="POST">

    <label>Réservation</label>
    <select name="reservation_id" required>
        <option value="">Choisir une réservation</option>

        <?php foreach($reservations as $reservation): ?>
            <option value="<?= e($reservation['RESERVATION_ID']); ?>">
                Réservation #<?= e($reservation['RESERVATION_ID']); ?>
            </option>
        <?php endforeach; ?>

    </select>
    <br><br>

    <label>Montant (centimes)</label>
    <input type="number" name="montant_cent" required>

    <br><br>

    <label>Date de paiement</label>
    <input type="date" name="date_paiement" required>

    <br><br>

    <label>Mode de paiement</label>
    <select name="mode" required>
        <option value="">Choisir un mode</option>
        <option value="especes">Espèces</option>
        <option value="carte">Carte</option>
        <option value="virement">Virement</option>
    </select>

    <br><br>

    <label>Référence cahier</label>
    <input type="text" name="ref_cahier">

    <br><br>

    <button type="submit">Ajouter</button>

</form>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Réservation</th>
            <th>Montant</th>
            <th>Date</th>
            <th>Mode</th>
            <th>Référence</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($paiements as $paiement): ?>
            <tr>
                <td><?= e($paiement['PAIEMENT_ID']); ?></td>
                <td>
                    <?= e($paiement['NOM']); ?>
                    <?= e($paiement['PRENOM']); ?>
                </td>
                <td><?= e($paiement['RESERVATION_ID']); ?></td>
                <td><?= e($paiement['MONTANT_CENT']); ?></td>
                <td><?= e($paiement['DATE_PAIEMENT']); ?></td>
                <td><?= e($paiement['MODE']); ?></td>
                <td><?= e($paiement['REF_CAHIER']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>