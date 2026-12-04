<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charaset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <title>Stagiaires (5)</title>
    </head>
    <body>
        <header>
            <h1>Stagiaires (5)</h1>
            <?php foreach ($stagiaires as $stagiaires): ?>
                <div class="card">
                    <h2 class ="nom"><?= $stagiaires["nom"] ?></h2>
                    <h2 class ="nom"><?= $stagiaires["prenom"] ?></h2>
                    <h3 class ="matricule"><?= $stagiaires["matricule"] ?></h3>
                    <p class ="data">Groupe</p><p class ="result"><?= $stagiaires["groupe"] ?></p>
                    <p class ="data">Filière</p><p class ="result"><?= $stagiaires["filiere"] ?></p>
                    <p class ="data">Ville</p><p class ="result"><?= $stagiaires["ville"] ?></p>
                    <p class ="data">Âge</p><p class ="result"><?= $stagiaires["age"] ?></p>
                    <p class ="data">Moyenne</p><p class ="result"><?= $stagiaires["moyenne"] ?></p>
                    <p class ="absences"><?= $stagiaires["absences"] ?>h d'absence</p>
                </div>
            <?php endforeach ?>
        </header>
    </body>
</html>