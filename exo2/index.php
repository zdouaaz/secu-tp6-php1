<?php
/*
 * TP 6 - Exercice 2 : Monitoring de serveurs
 */

// Tableau associatif de 6 serveurs (slide 64)
// status : "1" = online, "0" = offline
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => "1"),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => "1"),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => "1"),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => "1"),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => "0"),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => "1")
);

// Fonction avec paramètres et retour (slide 71)
// score = 100 - (cpu+ram)/2 (opérateurs arithmétiques, slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Critique si cpu > 85 OU ram > 90 (opérateurs || et relationnels, slide 66)
function estCritique($cpu, $ram) {
    return ($cpu > 85 || $ram > 90);
}

// Etat du serveur (conditions if / elseif / else, slide 67)
function getEtat($cpu, $ram, $score) {
    if (estCritique($cpu, $ram)) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

// Couleur de fond de la ligne (slide 67)
function getCouleur($status, $cpu, $ram, $score) {
    if ($status == "0") {
        return "rgb(200,200,200)";      // offline -> gris
    } elseif (estCritique($cpu, $ram)) {
        return "rgb(255,180,180)";      // critique -> rouge
    } elseif ($score >= 50) {
        return "rgb(180,255,180)";      // score >= 50 -> vert
    } else {
        return "rgb(255,220,150)";      // sinon -> orange
    }
}

// Variables du résumé (types primitifs, slide 60)
$totalOnline = 0;
$sommeScores = 0;
$meilleurServeur = "";
$meilleurScore = null; // null (slide 60)
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif (slide 69)
        foreach ($serveurs as $nom => $infos) {

            // Accès aux éléments d'un tableau associatif (slide 64)
            $cpu    = $infos['cpu'];
            $ram    = $infos['ram'];
            $status = $infos['status'];

            // Appels de fonctions (slide 71)
            $score   = calculerScore($cpu, $ram);
            $etat    = getEtat($cpu, $ram, $score);
            $couleur = getCouleur($status, $cpu, $ram, $score);

            // Condition if / else (slide 67), incrémentation (slide 66)
            if ($status == "1") {
                $texteStatus = "online";
                $totalOnline++;
            } else {
                $texteStatus = "offline";
            }

            $sommeScores += $score;

            // Recherche du meilleur score (slide 67)
            if ($meilleurScore === null || $score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurServeur = $nom;
            }

            // Génération de la ligne, CSS inline (slides 27, 60)
            echo "<tr class=\"row\" style=\"background-color:" . $couleur . ";\">";
            echo "<td class=\"serveur\">" . $nom . "</td>";
            echo "<td class=\"cpu\">" . $cpu . "</td>";
            echo "<td class=\"ram\">" . $ram . "</td>";
            echo "<td class=\"status\">" . $texteStatus . "</td>";
            echo "<td class=\"score\">" . $score . "</td>";
            echo "<td class=\"etat\">" . $etat . "</td>";
            echo "</tr>";
        }

        // Score moyen : count() (slide 65) et division (slide 66)
        $scoreMoyen = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- echo pour afficher les valeurs calculées (slide 25) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $scoreMoyen; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>