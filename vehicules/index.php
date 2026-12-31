    <?php

    require_once __DIR__ . '/../includes/functions.php';
    require_once __DIR__ . '/../classes/Vehicule.php';  

    $pdo = db();
    $errors = [];

    $sql = 'SELECT * FROM vehicule ORDER BY vehicule_id DESC';

    $stmt = $pdo->query($sql);

    $lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $vehicules = [];

    foreach($lignes as $ligne){
        $vehicules[] = new Vehicule(
            $ligne['MARQUE'],
            $ligne['MODELE'],
            $ligne['IMMATRICULATION'],
            $ligne['ANNEE'],
            $ligne['CARBURANT'],
            $ligne['COULEUR'],
            $ligne['KILOMETRAGE'],
            $ligne['PRIX_JOUR_CENT'],
            $ligne['VEHICULE_ID']
        );
    }

    $vehiculeModifier = null;
    $vehiculeSupprimer = null;

    if(isset($_GET['edit'])){

        $id = $_GET['edit'];

        $sql = 'SELECT * FROM vehicule WHERE VEHICULE_ID = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $vehiculeModifier = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];

        $sql = 'SELECT count(*) FROM reservation WHERE VEHICULE_ID = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
        $nombreReservations = $stmt->fetchColumn();
        if($nombreReservations > 0){
            $errors[] = "Impossible de supprimer ce véhicule : il possède des réservations.";
        }
        else{
            try{
                $sql = 'DELETE FROM vehicule WHERE VEHICULE_ID = :id';
    
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'id' => $id
                ]);
                redirect('index.php?deleted=1');
            }catch(PDOException $e){
                error_log($e->getMessage());
                $errors[] = "Une erreur est survenue lors de la suppression.";
            }
        }
    }

    
    
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $marque = $_POST['marque'];
        $modele = $_POST['modele'];
        $immatriculation = $_POST['immatriculation'];
        $annee = $_POST['annee'];
        $carburant = $_POST['carburant'];
        $couleur = $_POST['couleur'];
        $kilometrage = $_POST['kilometrage'];
        $prixJour = $_POST['prixJour'];

        if(empty($errors)){


            try{

                if(isset($_POST['vehicule_id'])){

                    $vehicule = new Vehicule($marque, $modele, $immatriculation, $annee, $carburant, $couleur, $kilometrage, $prixJour, $id);

                    $sql = 'UPDATE vehicule SET
                        MARQUE = :marque,
                        MODELE = :modele,
                        IMMATRICULATION = :immatriculation,
                        ANNEE = :annee,
                        CARBURANT = :carburant,
                        COULEUR = :couleur,
                        KILOMETRAGE = :kilometrage,
                        PRIX_JOUR_CENT = :prixJour
                        WHERE VEHICULE_ID = :id';
                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        'marque' => $vehicule->getMarque(),
                        'modele' => $vehicule->getModele(),
                        'immatriculation' => $vehicule->getImmatriculation(),
                        'annee' => $vehicule->getAnnee(),
                        'carburant' => $vehicule->getCarburant(),
                        'couleur' => $vehicule->getCouleur(),
                        'kilometrage' => $vehicule->getKilometrage(),
                        'prixJour' => $vehicule->getPrix_jour(),
                        'id' => (int) $_POST['vehicule_id']
                    ]);
                    redirect('index.php?success=1');
                }
                else{

                    $vehicule = new Vehicule($marque, $modele, $immatriculation, $annee, $carburant, $couleur, $kilometrage,
                        $prixJour);

                    $sql = 'INSERT INTO vehicule (
                        MARQUE,
                        MODELE,
                        IMMATRICULATION,
                        ANNEE,
                        CARBURANT,
                        COULEUR,
                        KILOMETRAGE,
                        PRIX_JOUR_CENT
                    )
                    VALUES(
                    :marque,
                    :modele,
                    :immatriculation,
                    :annee,
                    :carburant,
                    :couleur,
                    :kilometrage,
                    :prixJour
                    )';

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        'marque' => $vehicule->getMarque(),
                        'modele' => $vehicule->getModele(),
                        'immatriculation' => $vehicule->getImmatriculation(),
                        'annee' => $vehicule->getAnnee(),
                        'carburant' => $vehicule->getCarburant(),
                        'couleur' => $vehicule->getCouleur(),
                        'kilometrage' => $vehicule->getKilometrage(),
                        'prixJour' => $vehicule->getPrix_jour()
                    ]);
                    redirect('index.php?success=1');
            }
            }
            catch(PDOException $e){
                error_log($e->getMessage());
                $errors[] = "Une erreur est survenue.";
            }
            catch(InvalidArgumentException $e){
                $errors[] = $e->getMessage();
            }
        }
    }

    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des véhicules</title>
    </head>

    <body>
        <h2>Ajouter une véhicule</h2>
        <form method="POST">
            <?php if($vehiculeModifier):?>
                <input type="hidden" name="vehicule_id" value="<?= e($vehiculeModifier['VEHICULE_ID']); ?>">
            <?php endif; ?>
            <label>Marque :</label>
            <input type ="text" name="marque" required value="<?= $vehiculeModifier ? e($vehiculeModifier['MARQUE']) : '';?>"></input>
            <label>Modèle :</label>
            <input type="text" name="modele" required value="<?= $vehiculeModifier ? e($vehiculeModifier['MODELE']) : ''; ?>"></input>
            <label>Immatriculation :</label>
            <input type="text" name="immatriculation" required value="<?= $vehiculeModifier ? e($vehiculeModifier['IMMATRICULATION']) : ''; ?>"></input>
            <label>Année :</label>
            <input type="number" name="annee" required value="<?= $vehiculeModifier ? e($vehiculeModifier['ANNEE']) : ''; ?>" ></input>
            <label>Carburant :</label>
            <input type="text" name="carburant" required value="<?= $vehiculeModifier ? e($vehiculeModifier['CARBURANT']) : ''; ?>"></input>
            <label>Couleur :</label>
            <input type="text" name="couleur" value="<?= $vehiculeModifier ? e($vehiculeModifier['COULEUR']) : ''; ?>"></input>
            <label>Kilométrage :</label>
            <input type="number" name="kilometrage" required value="<?= $vehiculeModifier ? e($vehiculeModifier['KILOMETRAGE']) : ''; ?>"></input>
            <label>Prix / Jour en centime :</label>
            <input type="number" name="prixJour" required value="<?= $vehiculeModifier ? e($vehiculeModifier['PRIX_JOUR_CENT']) : ''; ?>"></input>
            <button type="submit">
                <?= $vehiculeModifier ? 'Modifier' : 'Ajouter'; ?>
            </button>
        </form>
        
        

        <?php if (isset($_GET['success'])): ?>
            <p>Le véhicule a été ajouté avec succès.</p>
        <?php endif; ?>

        <?php if(!empty($errors)):?>
            <?php foreach($errors as $error):?>
                <p><?= e($error); ?></p>
                <?php endforeach; ?>
                <?php endif;?>
        <table border="1">
            <thead>
                <tr>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Immatriculation</th>
                    <th>Année</th>
                    <th>Carburant</th>
                    <th>Couleur</th>
                    <th>Kilométrage</th>
                    <th>Prix / Jour (DH)</th>
                    <th>Action modifier</th>
                    <th>Action supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($vehicules as $vehicule): ?>
                <tr>
                    <td><?= e($vehicule->getMarque()) ?></td>
                    <td><?= e($vehicule->getModele()) ?></td>
                    <td><?= e($vehicule->getImmatriculation()); ?></td>
                    <td><?= e($vehicule->getAnnee()); ?></td>
                    <td><?= e($vehicule->getCarburant()); ?></td>
                    <td><?= e($vehicule->getCouleur()); ?></td>
                    <td><?= e($vehicule->getKilometrage()); ?></td>
                    <td><?= e($vehicule->getPrix_jour() / 100); ?> DH</td>
                    <td>
                        <a href="index.php?edit=<?= e($vehicule->getId()); ?>">Modifier</a>
                    </td>
                    <td>
                        <a href="index.php?delete=<?= e($vehicule->getId()); ?>">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
    </html>