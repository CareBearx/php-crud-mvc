<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <?php Require_once '../../includes/header.php'; ?>
    <h2 class="page-title"> Boek toevoegen </h2>

    <div class="form-container">
        <form action="../../app/http/controllers/boekenController.php" method="POST">
            <input type="hidden" name="action" value="create">

            <label for="naam">Boek naam</label>
            <input type="text" id="naam" name="name" maxlength="100" required>


            <label for="beschrijving">Beschrijving</label>
            <textarea id="beschrijving" name="description" rows="3" maxlength="1000" required></textarea>


            <label for="categorie">Categorie</label>
            <select id="categorie" name="category" required>
                <option>----- Kies de categorie -----</option>
                <option value="horror">Horror</option>
                <option value="non-fictie">Non-fictie</option>
                <option value="thriller">Thriller</option>
                <option value="fictie">Fictie</option>
                <option value="kinderboek">Kinderboek</option>
                <option value="educatief">Educatief</option>
                <option value="fantasy">Fantasy</option>
            </select>


            <label for="aantal">Aantal</label>
            <input type="number" id="aantal" name="amount" min="0" max="1000" required>


            <button type="submit">Boek toevoegen</button>

        </form>
    </div>
</body>

</html>