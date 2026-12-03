


<?php

if (!valider("connecte","SESSION")) {die("Veuillez vous connecter pour accéder à l'inventaire : <a href=\"index.php?view=login\"> Se connecter </a>");}

$mysqlClient = new PDO(
    'mysql:host=localhost;dbname=inventaire;charset=utf8',
    'root',
    ''
);

$tableau_correspondance = [
    "mp" => "matieres_premieres",
    "vq" => "visserie_quincaillerie",
    "oc"  => "outillage_coupant",
    "me"  => "metrologie",
    "om" => "outillage_a_main",
    "ce" => "consommables_et_epi",
    "am" => "accessoires_machines"
];

$noms = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `nom` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $noms[] = $ligne['nom'];
    }
}
$noms = array_unique($noms);
sort($noms);

$categories = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `catégorie` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $categories[] = $ligne['catégorie'];
    }
}
$categories = array_unique($categories);
sort($categories);

$sous_categories = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `sous-catégorie` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $sous_categories[] = $ligne['sous-catégorie'];
    }
}
$sous_categories = array_unique($sous_categories);
sort($sous_categories);

$specifications = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `spécification` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $specifications[] = $ligne['spécification'];
    }
}
$specifications = array_unique($specifications);
sort($specifications);

$localisations = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `localisation` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $localisations[] = $ligne['localisation'];
    }
}
$localisations = array_unique($localisations);
sort($localisations);

$quantites = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `quantité` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $quantites[] = $ligne['quantité'];
    }
}
$quantites = array_unique($quantites);
sort($quantites);

$etats = [];
foreach ($tableau_correspondance as $ta) {
    $req = $mysqlClient->query(
        "SELECT DISTINCT `état` FROM `$ta`"
    );
    while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
        $etats[] = $ligne['état'];
    }
}
$etats = array_unique($etats);
sort($etats);








//Formulaire affichage

if(isset($_POST["table"])){
    $code = $_POST["table"];
    if (!isset($tableau_correspondance[$code])) {
    die("Table invalide");
    }
    $table = $tableau_correspondance[$code];
    $requete = "SELECT * from " . $table;
    $requete = $mysqlClient->prepare($requete);
    $requete->execute();
    $tableau = $requete->fetchAll(PDO::FETCH_ASSOC);

    
};




//Formulaire recherche

if (!empty($_POST["nom"]) || !empty($_POST["cat"]) || !empty($_POST["sscat"]) || !empty($_POST["sscat"]) || !empty($_POST["loc"]) || !empty($_POST["spec"]) ||
 !empty($_POST["sscat"]) || !empty($_POST["qut"]) || !empty($_POST["etat"])){
    $conditions = [];
    $params = [];
    $nom = $_POST["nom"] ?? "";
    $cat = $_POST["cat"] ?? "";
    $sscat = $_POST["sscat"] ?? "";
    $type = $_POST["type"] ?? "";
    $loc = $_POST["loc"] ?? "";
    $spec = $_POST["spec"] ?? "";
    $dim = $_POST["dim"] ?? "";
    $qut = $_POST["qut"] ?? "";
    $etat = $_POST["etat"] ?? "";
if ($nom !== "") {
    $conditions[] = "nom LIKE ?";
    $params[] = "%$nom%";
}
if ($cat !== "") {
    $conditions[] = "catégorie LIKE ?";
    $params[] = "%$cat%";
}
if ($sscat !== "") {
    $conditions[] = "`sous-catégorie` LIKE ?";
    $params[] = "%$sscat%";
}
if ($type !== "") {
    $conditions[] = "type LIKE ?";
    $params[] = "%$type%";
}
if ($loc !== "") {
    $conditions[] = "localisation LIKE ?";
    $params[] = "%$loc%";
}
if ($spec !== "") {
    $conditions[] = "spécification LIKE ?";
    $params[] = "%$spec%";
}

if ($dim !== "") {
    $conditions[] = "dimensions LIKE ?";
    $params[] = "%$spec%";
}
if ($qut !== "") {
    $conditions[] = "quantité = ?";
    $params[] = (int)$qut;
}
if ($etat !== "") {
    $conditions[] = "état LIKE ?";
    $params[] = "%$etat%";
}
$where = "";
if (!empty($conditions)) {
    $where = " WHERE " . implode(" AND ", $conditions);
}
$parts = [] ;
$singleSelects = [];
foreach ($tableau_correspondance as $table) {
    $singleSelects[] = "SELECT * FROM `$table`" . $where;
}
$sql = implode(" UNION ", $singleSelects);
$fullParams = [];
foreach ($tableau_correspondance as $table) {
    $fullParams = array_merge($fullParams, $params);
}
$stmt = $mysqlClient->prepare($sql);
$stmt->execute($fullParams);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

};





//Formulaire ajout

if(isset($_POST["addnom"]) && isset($_POST["addcat"]) && isset($_POST["addsscat"]) && isset($_POST["addtype"]) && isset($_POST["addspec"]) && isset($_POST["addloc"])
    && isset($_POST["adddim"]) && isset($_POST["addquantite"]) && isset($_POST["addetat"])){
    $code = $_POST["addcat"];
    if (!isset($tableau_correspondance[$code])) {
    die("Table invalide");
    }
    $table = $tableau_correspondance[$code];
    $comm="";
    $comm = $_POST["addcomm"] ?? "";
    $requete = "INSERT INTO ".$table."(nom,`sous-catégorie`,type,`spécification`,dimensions,localisation,`quantité`,`état`,commentaire) VALUES (:n,:sc,:t,:s,:d,:l,:q,:e,:c)";
    $requete = $mysqlClient->prepare($requete);
    $requete->execute(['n'=>$_POST["addnom"],'sc'=>$_POST["addsscat"],'t'=>$_POST["addtype"],'s'=>$_POST["addspec"],'d'=>$_POST["adddim"],'l'=>$_POST["addloc"],'q'=>$_POST["addquantite"],'e'=>$_POST["addetat"],'c'=>$comm]); 
    header("Location: ".$_SERVER['PHP_SELF']."?ajout=ok");
    exit;
}






//Formulaire quantité

if(isset($_POST["modcat"])&&isset($_POST["modid"])&&isset($_POST["modsign"])&&isset($_POST["modqu"])){
    $code = $_POST["modcat"];
    if (!isset($tableau_correspondance[$code])) {
    die("Table invalide");
    }
    $table = $tableau_correspondance[$code];
    $check = $mysqlClient->prepare("SELECT id, quantité FROM `$table` WHERE id = :id");
    $check->execute(['id' => $_POST["modid"]]);
    $obj = $check->fetch(PDO::FETCH_ASSOC);
}


?>





<!DOCTYPE html>
<html>

<head>

    <style>table {border-collapse: collapse;}
        div {display:flex;
            flex-direction: column;}
        .ajout {display:flex;
                align-items: flex-end;}
    </style> <!-- Provisoire, à mettre dans style.css -->
</head>

<body>



    <main>


<!-- Afficher une table -->
<details>
    <summary>Afficher une catégorie de l'inventaire</summary>
<form method="POST">
    <select name="table">
        <option value="" disabled selected>
            Sélectionner une catégorie
        </option>
        <option value="mp">Matières Premières</option>
        <option value="vq">Visserie et Quincaillerie</option>
        <option value="oc">Outillage Coupant</option>
        <option value="me">Métrologie</option>
        <option value="om">Outillage à Main</option>
        <option value="am">Accessoires Machines</option>
        <option value="ce">Consommables et EPI</option>
    </select>

    <button type="submit">Afficher la catégorie</button>
</form>
</details>
<br>
<br>








<!-- Rechercher un objet -->
<details>
    <summary>Rechrecher un objet dans l'inventaire</summary>
<form method="POST">
    <input list="liste_nom" name="nom" placeholder="Nom">
        <datalist id="liste_nom">
            <?php foreach($noms as $n): ?>
                <option value="<?= htmlspecialchars($n) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_cat" name="cat" placeholder="Catégorie">
        <datalist id="liste_cat">
            <?php foreach($categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_sscat" name="sscat" placeholder="Sous-catégorie">
        <datalist id="liste_sscat">
            <?php foreach($sous_categories as $sscat): ?>
                <option value="<?= htmlspecialchars($sscat) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_type" name="type" placeholder="Type">
        <datalist id="liste_type">
            <?php foreach($type as $typ): ?>
                <option value="<?= htmlspecialchars($typ) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_spec" name="spec" placeholder="Spéfication">
        <datalist id="liste_spec">
            <?php foreach($specifications as $spec): ?>
                <option value="<?= htmlspecialchars($spec) ?>">
            <?php endforeach; ?>
        </datalist>

      <input list="liste_dim" name="dim" placeholder="Dimensions">
        <datalist id="liste_dim">
            <?php foreach($dimensions as $dim): ?>
                <option value="<?= htmlspecialchars($dim) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_loc" name="loc" placeholder="Localisation">
        <datalist id="liste_loc">
            <?php foreach($localisations as $loc): ?>
                <option value="<?= htmlspecialchars($loc) ?>">
            <?php endforeach; ?>
        </datalist>


    <input list="liste_qut" name="qut" placeholder="Quantité">
        <datalist id="liste_qut">
            <?php foreach($quantites as $qut): ?>
                <option value="<?= htmlspecialchars($qut) ?>">
            <?php endforeach; ?>
        </datalist>

    <input list="liste_etat" name="etat" placeholder="État">
        <datalist id="liste_etat">
            <?php foreach($etats as $e): ?>
                <option value="<?= htmlspecialchars($e) ?>">
            <?php endforeach; ?>
        </datalist>



    <button type="submit">Rechercher</button>

</form>
</details>
<br>
<br>









<!-- Ajouter un nouvel objet -->
<details>
    <summary>Ajouter un nouvel objet dans l'inventaire</summary>
<form class="ajout" method="POST">
    <div><p>Nom de l'objet</p><input type="text" name="addnom" required></div>
    <div><p>Catégorie</p><select name="addcat" required>
        <option value="" disabled selected>
            Sélectionner une table
        </option>
        <option value="mp">Matières Premières</option>
        <option value="vq">Visserie et Quincaillerie</option>
        <option value="oc">Outillage Coupant</option>
        <option value="me">Métrologie</option>
        <option value="om">Outillage à Main</option>
        <option value="am">Accessoires Machines</option>
        <option value="ce">Consommables et EPI</option>
    </select></div>
    <div><p>Sous-catégorie</p><input type="text" name="addsscat" required></div>
    <div><p>Type</p><input type="text" name="addtype" required></div>
    <div><p>Spécification</p><input type="text" name="addspec" required></div>
    <div><p>Dimensions</p><input type="text" name="adddim" required></div>
    <div><p>Localisation</p><input type="text" name="addloc" required></div>
    <div><p>Quantité</p><input type="text" name="addquantite" required></div>
    <div><p>État</p><input type="text" name="addetat" required></div>
    <div><p>Commentaire (optionnel)</p><input type="text" name="addcomm" ></div>
    <button type="submit">Ajouter l'objet la table</button>
</form>
</details>
<br>
<br>
    





<!-- modifier la quantité disponible -->
<details>
    <summary>Modifier la quantité d'un objet</summary>
<form class="ajout" method='POST'>
    <div><p>Catégorie de l'objet</p><select name="modcat" required>
        <option value="" disabled selected>
            Sélectionner une catégorie
        </option>
        <option value="mp">Matières Premières</option>
        <option value="vq">Visserie et Quincaillerie</option>
        <option value="oc">Outillage Coupant</option>
        <option value="me">Métrologie</option>
        <option value="om">Outillage à Main</option>
        <option value="am">Accessoires Machines</option>
        <option value="ce">Consommables et EPI</option>
    </select></div>
    <div><p>Identifiant de l'objet</p><input type="number" name="modid" required></div>
    <div><select name="modsign" required>
        <option value=1>Ajouter à la table</option>
        <option value=-1>Retirer à la table</option>
    </select></div>
    <div><p>Modification de la quantité</p><input type="number" name="modqu" required></div>
    <button type="submit">Enregistrer la modification</button>
</form>
</details>
<br>
<br>



<?php
if(isset($_POST["table"])){
    if (!empty($tableau)){
        echo "<table border='1'>";

        echo "<tr>";
        foreach (array_keys($tableau[0]) as $colonne){
            echo "<th>$colonne</th>";
        }
        echo "</tr>";

        foreach ($tableau as $ligne){
            echo "<tr>";
            foreach ($ligne as $valeur){
                echo "<td>".htmlspecialchars($valeur)."</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    };
}

if (!empty($_POST["nom"]) || !empty($_POST["cat"]) || !empty($_POST["sscat"]) || !empty($_POST["type"]) || !empty($_POST["loc"]) || !empty($_POST["spec"]) || 
                                                                                    !empty($_POST["dim"]) || !empty($_POST["qut"]) || !empty($_POST["etat"])){
    if (!empty($results)) {
        echo "<table border='1'>";
        echo "<tr>";
        foreach (array_keys($results[0]) as $col) {
            echo "<th>$col</th>";
        }
        echo "</tr>";
        foreach ($results as $row) {
            echo "<tr>";
            foreach ($row as $val) {
                echo "<td>" . htmlspecialchars($val) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Aucun résultat";
    }
}


if(isset($_GET['ajout']) && $_GET['ajout'] === 'ok'){
    echo "<p style='color:green;'>Objet ajouté avec succès</p>";
}


if(isset($_POST["modcat"])&&isset($_POST["modid"])&&isset($_POST["modsign"])&&isset($_POST["modqu"])){
    if (!$obj) {
        echo "<p style='color:red;'>Erreur : objet introuvable</p>";
    exit;
    }
    if ((($_POST["modsign"]<0)&&($obj['quantité'] < $_POST["modqu"])||$_POST["modqu"]<0)) {
        echo "<p style='color:red;'>Quantité insuffisante ou invalide</p>";
        exit;
    }
    $requete = "UPDATE `$table` SET `quantité` = `quantité` + :q WHERE id = :id";
    $requete = $mysqlClient->prepare($requete);
    $requete->execute(['q'=>(int)$_POST["modqu"]*(int)$_POST["modsign"],'id'=>(int)$_POST["modid"]]);
    echo "<p style='color:green;'>Modification enrgistrée</p>";
}

?>




    </main>
</body>
</html>
