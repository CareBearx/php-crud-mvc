<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel='stylesheet' href="public_html/css/style.css">
</head>

<body>
    <?php Require_once 'includes/header.php'; ?>
    <h2 class="page-title"> Overzicht </h2>

    <?php
    if(isset($_GET['confirmation'])) {
        echo '<p class="confirm">Het boek is succesvol opgeslagen</p>';
    }

    if(isset($_GET['updated'])) {
        echo '<p class="confirm">Het boek is succesvol bijgewerkt</p>';
    }

       if(isset($_GET['deleted'])) {
        echo '<p class="confirm">Het boek is succesvol verwijderd</p>';
    }



// <!-- database verbinding -->
require_once 'config/conn.php';

//  <!-- query-->
$query = 'SELECT * FROM boeken';


//   <!-- prepare -->
$statement = $conn->prepare($query);

//    <!-- execute -->
$statement->execute();


    // <!-- fetch all -->
$books = $statement->fetchall();



if (count($books) > 0) {

?>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Naam</th>
                    <th>Beschrijving</th>
                    <th>Categorie</th>
                    <th>Aantal</th>
                    <th>Aangemaakt op</th>
                    <th>Bewerkt op</th>
                    <th>acties</th>
                <tr>
            </thead>

            <tbody>
                <?php
                foreach($books as $book) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($book['name'])."</td>";
                echo "<td>".htmlspecialchars($book['description']). "</td>";
                echo "<td>".htmlspecialchars($book['category']). "</td>";
                echo "<td>".htmlspecialchars($book['amount']). "</td>";
                echo "<td>".date("d-m-Y H:i:s", strtotime($book['created_on'])). "</td>";
                

                echo "<td>";
                
                if($book['edited_on'] !== null) { 
                    
                echo date("d-m-Y H:i:s", strtotime($book['edited_on']));
                
                } else {

                    echo'-';
                }
                    
                echo "</td>";

                echo "<td><a href='public_html/boekenbeheer/edit.php?id=".htmlspecialchars($book['id'])."'>Bewerken</a></td>";
                echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <?php

} else {
    echo '<p class="books-empty">Er zijn geen nog geen boeken ingevoerd.</p>';
}
?>

    </div>



</body>

</html>