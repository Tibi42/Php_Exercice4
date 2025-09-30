<?php 
declare(strict_types=1); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness</title>
</head>
<body>
    <?php

    $personne = [
        "nom" => "John",
        "age" => 35,
        "poids" => 70,
        "taille" => 1.75,
        "sexe" => "homme",
        "activite" => 1.2,
        "pas" => [10000, 12000, 8000, 4000, 9000],
    ];
    $pasM = array_sum($personne["pas"]) / 5;
    echo "La moyenne de pas de {$personne['nom']} est de $pasM<br>";

    $imcPersonne = $personne["poids"] / ($personne["taille"] * $personne["taille"]);
    echo "L'IMC de {$personne['nom']} est de $imcPersonne<br>";

    $nomUtilisateur = "John";
    $age = 20;
    $poids = 70;
    $taille = 1.75;
    $sexe = "homme";
    $activite = 1.2;
    $pas = 10000;
    
    $imc = $poids / ($taille * $taille);
    echo "L'IMC de $nomUtilisateur est de $imc<br>";

    // poids ideal
    $poidsIdealFemme = $taille * 100 - 100 - ($taille * 100 - 150) / 2.5;
    $poidsIdealHomme = $taille * 100 - 100 - ($taille * 100 - 150) / 4;
    echo "Le poids idéal de d'une femme est de $poidsIdealFemme<br>";
    echo "Le poids idéal de $nomUtilisateur est de $poidsIdealHomme<br>";
    
    // Metabolisme basal
    $femmeMB = 447.593 + (9.247 * $poids) + (3.098 * $taille * 100) - (4.330 * $age);
    $hommeMB = 88.362 + (13.397 * $poids) + (4.799 * $taille * 100) - (5.677 * $age);
    echo "Le métabolisme basal de $ est de $femmeMB<br>";
    echo "Le métabolisme basal de $nomUtilisateur est de $hommeMB<br>";

    // Besoin calorique : metabolisme * niveau d'eactiviité
    $besoinCoaloriqueF = $femmeMB * $activite;
    $besoinCoaloriqueH = $hommeMB * $activite;
    echo "Le besoin calorique de $ est de $besoinCoaloriqueF<br>";
    echo "Le besoin calorique de $nomUtilisateur est de $besoinCoaloriqueH<br>";

    // Analyse avec operateur ternaire
    $imcAnalyse = $imc < 18.5 ? "Sous poids" : ($imc >= 18.5 && $imc <= 25 ? "Poids normal" : ($imc >= 25 && $imc <= 30 ? "Obésité" : ""));
    echo "L'analyse de l'IMC de $nomUtilisateur est de $imcAnalyse<br>";
    
    // Analyse avec operateur 
    $imcAnalyseMatch = match ($imc) {
        $imc < 18.5 => "Sous poids",
        $imc >= 18.5 && $imc <= 25 => "Poids normal",
        $imc >= 25 && $imc <= 30 => "Surpoids",
        default => "Obésité"
    };
    echo "L'analyse de l'IMC de $nomUtilisateur est de $imcAnalyseMatch<br>";

    //  Niveau d'activité avec operateur logique
    $niveauActivite = $activite >= 1.7 && $pas >= 12000 ? "Trés actif" : ($activite >= 1.55 && $pas >=8000 ? "Actif" : ($activite >= 1.4 || $pas >= 6000 ? "Sédentaire" : ""));
    echo "Le niveau d'activité de $nomUtilisateur est de $niveauActivite<br>";
    
    //  Comparaison spaceship
    $performance = $pas <=> 10000;
    if ($performance === 0) {
        $performance = "bon";
    } elseif ($performance === 1) {
        $performance = "excellent";
    } else {
        $performance = "Mauvais";
    }
    echo "La performance de $nomUtilisateur est de $performance<br>";

    //  comparaison spaceship poids actuel et poids ideal
    $poisdIdeal = $sexe === "homme" ? $poidsIdealHomme : $poidsIdealFemme;
    $performance = $poids <=> $poisdIdeal;
    if ($performance === 0) {
        $performance = "Poids normal";
    } elseif ($performance === 1) {
        $performance = "Sous poids";
    } else {
        $performance = "Surpoids";
    }
    echo "La performance de $nomUtilisateur est de $performance<br>";

    // Messages personnalisés
    $message = match ($performance) {
        "Poids normal" => "Vous avez un poids normal",
        "Sous poids" => "Vous avez un poids sous le poids idéal",
        "Surpoids" => "Vous avez un poids au dessus du poids idéal",
        default => "Vous avez un poids normal"
    };
    echo "Le message de $nomUtilisateur est de $message<br>";

    // Messages personnalisés avec operateur ternaire
    $message = $performance === "Poids normal" ? "Vous avez un poids normal" : ($performance === "Sous poids" ? "Vous avez un poids sous le poids idéal" : ($performance === "Surpoids" ? "Vous avez un poids au dessus du poids idéal" : "Vous avez un poids normal"));
    echo "Le message de $nomUtilisateur est de $message<br>";

    // Conseils santé selon l'imc
    $conseil = match ($imc) {
        $imc < 18.5 => "Vous avez un poids sous le poids idéal, vous devriez augmenter votre poids",
        $imc >= 18.5 && $imc <= 25 => "Vous avez un poids normal, vous devriez maintenir votre poids",
        $imc >= 25 && $imc <= 30 => "Vous avez un poids au dessus du poids idéal, vous devriez diminuer votre poids",
        default => "Vous avez un poids normal, vous devriez maintenir votre poids"
    };
    echo "Le conseil de $nomUtilisateur  est de $conseil<br>";

    // Message de motivation avec coalescence nulle ($_POST['moral'] ?? null)
    $_POST['moral'] = "bon";
    $messageMotivation = $_POST['moral'] ?? null;
    echo "Le message de motivation de $nomUtilisateur est : $messageMotivation<br>";

    // calcul du nombre de calorie recommandées


    // Mise en forme du rapport fitness

    echo "<pre>";
    echo "=== RAPPORT FITNESS - " . strtoupper($nomUtilisateur) . " ===\n";
    echo "Âge: {$age} ans | Poids: {$poids} kg | Taille: {$taille} m | IMC: " . number_format($imc, 1)."\n";
    echo "Poids idéal: " . number_format($poisdIdeal, 1) . " kg | Différence: " . ($poids >= $poisdIdeal ? "+" : "-") . number_format(abs($poids - $poisdIdeal), 1) . " kg\n";
    echo "Métabolisme basal: " . round($hommeMB) . " cal | Besoins quotidiens: " . round($besoinCoaloriqueH) . " cal | Calories recommandées: " . round($besoinCoaloriqueH) . " cal\n";
    echo "Moyenne pas/jour: " . number_format($pas) . " | Performance vs objectif: {$performance} | [{$niveauActivite}]\n";
    echo "{$conseil}\n";
    echo "</pre>";""
    ?>
</body>
</html>