<?php
// Tableau associatif des serveurs
// Chaque serveur contient : cpu (%), ram (%), status ("1" ou "0")
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Fonction qui calcule le score d'un serveur
// score = 100 - (cpu + ram) / 2
function calculerScore($cpu, $ram) {
    return 100 - (($cpu + $ram) / 2);
}

// Fonction qui détermine l'état d'un serveur
function determinerEtat($cpu, $ram, $score) {
    // Critique si cpu > 85 ou ram > 90
    if ($cpu > 85 || $ram > 90) {
        return "CRITIQUE";
    }
    // Sinon, si le score est suffisant
    if ($score >= 50) {
        return "OK";
    }
    // Sinon, attention
    return "ATTENTION";
}

// Fonction qui retourne la couleur de fond d'une ligne
function couleurLigne($status, $etat, $score) {
    // Un serveur offline est toujours gris
    if ($status == "0") {
        return "rgb(200,200,200)";
    }
    // Critique -> rouge
    if ($etat == "CRITIQUE") {
        return "rgb(255,180,180)";
    }
    // Score >= 50 -> vert
    if ($score >= 50) {
        return "rgb(180,255,180)";
    }
    // Sinon -> orange
    return "rgb(255,220,150)";
}

// Variables pour le résumé
$totalOnline = 0;
$sommeScores = 0;
$meilleurServeur = "";
$meilleurScore = -1;
$nombreServeurs = count($serveurs);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>

    <!-- Tableau HTML avec bordure -->
    <table id="table1" border="1">
        <thead>
            <tr>
                <th>Serveur</th>
                <th>CPU%</th>
                <th>RAM%</th>
                <th>Status</th>
                <th>Score</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Parcours des serveurs
            foreach ($serveurs as $nom => $infos) {
                $cpu    = $infos["cpu"];
                $ram    = $infos["ram"];
                $status = $infos["status"];

                // Calculs
                $score = calculerScore($cpu, $ram);
                $etat  = determinerEtat($cpu, $ram, $score);
                $bg    = couleurLigne($status, $etat, $score);

                // Mise à jour du résumé
                if ($status == "1") {
                    $totalOnline++;
                }
                $sommeScores += $score;
                if ($score > $meilleurScore) {
                    $meilleurScore = $score;
                    $meilleurServeur = $nom;
                }

                // Texte affiché pour le status
                $statusTexte = ($status == "1") ? "online" : "offline";
            ?>
                <!-- Ligne avec couleur de fond conditionnelle -->
                <tr class="row" style="background-color: <?php echo $bg; ?>;">
                    <td class="serveur"><?php echo $nom; ?></td>
                    <td class="cpu"><?php echo $cpu; ?></td>
                    <td class="ram"><?php echo $ram; ?></td>
                    <td class="status"><?php echo $statusTexte; ?></td>
                    <td class="score"><?php echo $score; ?></td>
                    <td class="etat"><?php echo $etat; ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <!-- Résumé -->
    <h3>Résumé</h3>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $sommeScores / $nombreServeurs; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>

</body>
</html>