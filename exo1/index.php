<?php
/*
 * TP 6 - Exercice 1 : Etudiants-Note
 * Commentaire sur plusieurs lignes (slide 59).
 */

// Déclaration d'un tableau associatif : clé = nom, valeur = moyenne (slide 64)
$etudiantsNote = array(
    'JOHN'   => 9,
    'BOB'    => 15.5,
    'RAYANE' => 7,
    'ROSIE'  => 13
);

// Fonction avec paramètre et retour (slide 71)
// Opérateur relationnel >= (slide 66)
function estAdmissible($note) {
    return $note >= 10; // retourne un booléen (slide 60)
}

// Couleurs : constantes avec define (slide 60)
define("ROUGE", "rgb(251,173,173)");
define("VERT", "rgb(136,248,136)");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif clé => valeur (slide 69)
        foreach ($etudiantsNote as $etudiant => $note) {

            // Condition if / else (slide 67), appel de fonction (slide 71)
            if (estAdmissible($note)) {
                $couleur = VERT;
            } else {
                $couleur = ROUGE;
            }

            // echo + concaténation avec le point (slides 25, 60), CSS inline
            echo "<tr class=\"row\">";
            echo "<td class=\"etud\">" . $etudiant . "</td>";
            echo "<td class=\"note\" style=\"background-color:" . $couleur . ";\">" . $note . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>