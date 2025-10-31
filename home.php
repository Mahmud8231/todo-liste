
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Accueil</title>
</head>

<body>
    <header>
    <?php include __DIR__.'/includes/header.php'; ?>
    </header>
    <main class="container-sm mt-5 mb-5">
    <h1 class="display-2">Mini-app TodoList</h1>
    <p>créez et gérez des taches (stockage en <i class="text-danger">$_SESSION</i>).</p>
    <div>
        <button type="button" class="btn btn-primary m-3" href="/tasks/liste.php">Voir la liste</button>
        <button type="button" class="btn btn-light border-black m-3" href="/tasks/form.php">Nouvelle tache</button>
    </div>
    </main>
    <?php include __DIR__. '/includes/footer.php'; ?>
</body>

</html>