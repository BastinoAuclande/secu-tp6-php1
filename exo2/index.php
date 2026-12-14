<?php
// ============================================================
// TP6 - Exercice 2 : Monitoring de serveurs
// ============================================================

// Ici on déclare un tableau associatif de serveurs (vu dans le slide 25)
// Chaque serveur est un tableau associatif contenant cpu, ram et status
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Ici on déclare une fonction qui calcule le score d'un serveur (vu dans le slide 30)
// Formule : score = 100 - (cpu + ram) / 2
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Ici on déclare une fonction qui détermine l'état d'un serveur (vu dans le slide 30)
// CRITIQUE si cpu > 85 OU ram > 90
// OK si score >= 50
// ATTENTION sinon
function determinerEtat($cpu, $ram, $score) {
    // Ici on utilise une structure conditionnelle avec opérateur logique OR (vu dans le slide 35)
    if ($cpu > 85 || $ram > 90) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

// Ici on déclare une fonction qui retourne la couleur de fond selon les règles (vu dans le slide 30)
function determinerCouleur($status, $etat, $score) {
    // Priorité 1 : offline → gris
    if ($status == "0") {
        return "rgb(200,200,200)";
    }
    // Priorité 2 : Critique → rouge
    if ($etat == "CRITIQUE") {
        return "rgb(255,180,180)";
    }
    // Priorité 3 : Score >= 50 → vert
    if ($score >= 50) {
        return "rgb(180,255,180)";
    }
    // Sinon → orange
    return "rgb(255,220,150)";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - Exercice 2 : Monitoring de serveurs</title>
</head>
<body>

    <!-- Ici on crée le tableau HTML avec id="table1" et border="1" -->
    <table id="table1" border="1">
        <!-- Ligne d'en-tête (sans classe row) -->
        <tr>
            <td>Serveur</td>
            <td>CPU%</td>
            <td>RAM%</td>
            <td>Status</td>
            <td>Score</td>
            <td>État</td>
        </tr>

        <?php
        // Variables pour le résumé (initialisées avant la boucle)
        // Ici on déclare et initialise des variables (vu dans le slide 15)
        $totalOnline = 0;
        $sommeScores = 0;
        $meilleurServeur = "";
        $meilleurScore = -1;

        // Ici on utilise une boucle foreach pour parcourir le tableau associatif (vu dans le slide 45)
        foreach ($serveurs as $nom => $infos) {

            // Extraction des valeurs du serveur courant
            $cpu = $infos["cpu"];
            $ram = $infos["ram"];
            $status = $infos["status"];

            // Ici on appelle les fonctions de calcul (vu dans le slide 30)
            $score = calculerScore($cpu, $ram);
            $etat = determinerEtat($cpu, $ram, $score);
            $couleur = determinerCouleur($status, $etat, $score);

            // Ici on utilise une structure conditionnelle pour le status (vu dans le slide 35)
            if ($status == "1") {
                $statusTexte = "online";
                $totalOnline++;  // Ici on incrémente un compteur (vu dans le slide 18)
            } else {
                $statusTexte = "offline";
            }

            // Mise à jour du résumé : somme des scores
            $sommeScores += $score;

            // Mise à jour du meilleur serveur (score le plus élevé)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurServeur = $nom;
            }

            // Ici on affiche la ligne avec la classe row et la couleur conditionnelle (CSS inline)
            echo '<tr class="row" style="background-color:' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $statusTexte . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        // Calcul du score moyen : somme / nombre de serveurs
        // Ici on utilise la fonction count() pour obtenir la taille du tableau (vu dans le slide 25)
        $moyenneScores = $sommeScores / count($serveurs);
        ?>

    </table>

    <!-- ===== RÉSUMÉ ===== -->
    <!-- Ici on utilise des paragraphes avec les id demandés -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenneScores; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>

</body>
</html>