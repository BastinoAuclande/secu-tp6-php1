<?php
// ============================================================
// TP6 - Exercice 1 : Étudiants et notes
// ============================================================

// Ici on déclare un tableau associatif (vu dans le slide 25)
// Les clés sont les noms, les valeurs sont les moyennes (float)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Ici on déclare une fonction avec paramètre et valeur de retour (vu dans le slide 30)
// La fonction vérifie si une note est supérieure ou égale à 10
function estAdmissible($note) {
    // Ici on utilise une structure conditionnelle if/else (vu dans le slide 35)
    if ($note >= 10) {
        return true;
    } else {
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 - Exercice 1 : Étudiants et notes</title>
</head>
<body>

    <!-- Ici on crée un tableau HTML avec id="table1" et border="1" -->
    <table id="table1" border="1">
        <!-- Ligne d'en-tête (sans classe row, donc pas colorée) -->
        <tr>
            <td>Etudiant</td>
            <td>Note</td>
        </tr>

        <?php
        // Ici on utilise une boucle foreach pour parcourir un tableau associatif (vu dans le slide 45)
        // La boucle parcourt chaque étudiant (clé) et sa note (valeur)
        foreach ($etudiantsNote as $etudiant => $note) {

            // Ici on appelle la fonction estAdmissible avec la note courante (vu dans le slide 30)
            $admissible = estAdmissible($note);

            // Ici on utilise une structure conditionnelle pour choisir la couleur de fond (vu dans le slide 35)
            if ($admissible) {
                // RGB(136,248,136) : fond vert pour les admissibles
                $couleurFond = "rgb(136,248,136)";
            } else {
                // RGB(251,173,173) : fond rouge pour les non admissibles
                $couleurFond = "rgb(251,173,173)";
            }

            // Ici on affiche une ligne de tableau avec la classe row et la couleur de fond (CSS inline)
            echo '<tr class="row" style="background-color:' . $couleurFond . ';">';
            // Ici on affiche la cellule de l'étudiant avec la classe etud
            echo '<td class="etud">' . $etudiant . '</td>';
            // Ici on affiche la cellule de la note avec la classe note
            echo '<td class="note">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>

</body>
</html>