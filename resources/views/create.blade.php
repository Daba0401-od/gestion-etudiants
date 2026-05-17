<!DOCTYPE html>
<html>
<head>
    <title>Ajouter étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Ajouter un étudiant</h2>

<form action="{{ route('etudiants.store') }}" method="POST">
    @csrf

    <div class="mb-2">
        <input type="text" name="nom" class="form-control" placeholder="Nom">
    </div>

    <div class="mb-2">
        <input type="text" name="prenom" class="form-control" placeholder="Prénom">
    </div>

    <div class="mb-2">
        <input type="email" name="email" class="form-control" placeholder="Email">
    </div>

    <div class="mb-2">
        <input type="text" name="telephone" class="form-control" placeholder="Téléphone">
    </div>

    <div class="mb-2">
        <input type="text" name="filiere" class="form-control" placeholder="Filière">
    </div>

    <button class="btn btn-primary">Enregistrer</button>

</form>

</body>
</html>