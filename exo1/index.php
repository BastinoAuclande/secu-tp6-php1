<?php
// Tableau associatif : clé = nom de l'étudiant, valeur = sa moyenne
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Fonction qui vérifie si une note est suffisante (>= 10)
function estAdmissible($note) {
    return $note >= 10;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Étudiants et notes</title>
</head>
<body>

    <!-- Tableau HTML avec bordure -->
    <table id="table1" border="1">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Parcours du tableau associatif
            foreach ($etudiantsNote as $nom => $note) {
                // On détermine la couleur de fond selon l'admissibilité
                if (estAdmissible($note)) {
                    // Vert : RGB(136,248,136) -> #88F888
                    $bg = "rgb(136,248,136)";
                } else {
                    // Rouge : RGB(251,173,173) -> #FBADAD
                    $bg = "rgb(251,173,173)";
                }
            ?>
                <!-- Ligne avec couleur de fond conditionnelle -->
                <tr class="row" style="background-color: <?php echo $bg; ?>;">
                    <td class="etud"><?php echo $nom; ?></td>
                    <td class="note"><?php echo $note; ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

</body>
</html>