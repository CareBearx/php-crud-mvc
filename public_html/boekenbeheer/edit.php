<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <?php
Require_once '../../includes/header.php';

$id = $_GET['id'] ?? NULL;

if (is_numeric($id)) {


//1 verbinding 
require_once '../../config/conn.php';

//2 query
$query = "

SELECT * FROM boeken WHERE id = :id

";

//3 prepare
$statement = $conn->prepare($query);

//4 execute
$statement->execute([

':id' => $id

]);

//5 fetch 
$boek = $statement->fetch();

}

?>


    <h2 class="page-title"> Boek bewerken </h2>
    <div class="form-container">
    <form action="../../app/http/controllers/boekenController.php" method="POST">

        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $id ?>">

        <label for="naam">Boek naam</label>
        <input type="text" id="naam" name="name" maxlength="100" value="<?php echo htmlspecialchars($boek['name']) ?>" required>


        <label for="beschrijving">Beschrijving</label>
        <textarea id="beschrijving" name="description" rows="3" maxlength="1000" required><?php echo htmlspecialchars($boek['description']) ?></textarea>


        <label for="categorie">Categorie</label>
        <select id="categorie" name="category" required>
            <option>----- Kies de categorie -----</option>
            <option value="horror" <?php if($boek['category'] === 'horror') {echo 'selected';} ?>>Horror</option>
            <option value="non-fictie" <?php if($boek['category'] === 'non-fictie') {echo 'selected';} ?>>Non-fictie
            </option>
            <option value="thriller" <?php if($boek['category'] === 'thriller') {echo 'selected';} ?>>Thriller</option>
            <option value="fictie" <?php if($boek['category'] === 'fictie') {echo 'selected';} ?>>Fictie</option>
            <option value="kinderboek" <?php if($boek['category'] === 'kinderboek') {echo 'selected';} ?>>Kinderboek
            </option>
            <option value="educatief" <?php if($boek['category'] === 'educatief') {echo 'selected';} ?>>Educatief
            </option>
            <option value="fantasy" <?php if($boek['category'] === 'fantasy') {echo 'selected';} ?>>Fantasy
            </option>
        </select>


        <label for="aantal">Aantal</label>
        <input type="number" id="aantal" name="amount" min="0" max="1000" value="<?php echo htmlspecialchars($boek['amount']) ?>" required>

        <div class="form-buttons">
        <button type="submit">Boek wijzigen</button>
        <button><a href="/index.php">Annuleren</a></button>
</div>
    </form>

    <form action="../../app/http/controllers/boekenController.php" method="POST" onsubmit="return confirm('Weet je zeker dat je dit boek wilt verwijderen?')">

        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id) ?>">
        <button class="delete-button" type="submit">Boek verwijderen</button>

    </form>


</div>

  
</body>

</html>