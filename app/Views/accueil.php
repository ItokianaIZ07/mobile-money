<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caisse - Home</title>
    <link rel="stylesheet" href="/assets/css/styleAccueil.css"> 
</head>
<body>

    <header class="main-header">
        <div class="header-container">
            <h1 class="logo">Caisse GS</h1>
            <nav class="navigation">
                <a href="/" class="nav-link active">Home</a>
                <a href="/produit" class="nav-link">Produit</a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="form-container">
            <form action="/validate" method="POST" class="custom-form">
                <h2>Veuillez choisir le numéro de caisse</h2>
                
                <div class="form-group">
                    <label for="caisseNum">Numéro caisse :</label>
                    <select name="caisseNum" id="caisseNum" required>
                        <option value="" disabled selected>Sélectionnez une caisse...</option>
                        <?php foreach($caisse as $c) { ?>
                            <option value="<?= $c["numero"] ?>"><?= $c["numero"] ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit">Valider</button>
            </form>
        </div>
    </main>

</body>
</html>