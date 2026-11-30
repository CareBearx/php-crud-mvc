<?php

require_once $_SERVER['DOCUMENT_ROOT'].'/config/config.php';

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Deze pagina accepteerd alleen POST requests');
    }

$action = $_POST['action'] ?? '';

if ($action == 'create') {

    // Stap 1: Databaseverbinding laden
    require_once '../../../config/conn.php';

    // Stap 3: Formuliergegevens ophalen en in variabelen zetten
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');


    $amount = $_POST['amount'] ?? '';


    $category = $_POST['category'] ?? '';

    $allowed_category = [
        'horror', 
        'non-fictie', 
        'thriller', 
        'fictie', 
        'kinderboek', 
        'educatief',
        'fantasy'
    ];

    // Stap 5: Eventuele fouten opslaan in $errors

    $errors = [];

    if ($name == '' || strlen($name) > 100) {
        $errors[] = 'Naam is verplicht en mag maximaal 100 tekens bevatten';
    }

    if($description == '' || strlen($description) > 1000) {
        $errors[] = 'Beschrijving is verplicht en mag maximaal 1000 tekens bevatten';
    }

    if (filter_var($amount, FILTER_VALIDATE_INT) === false || $amount < 0 || $amount > 1000) {
        
        $errors[] = 'Vul een geldig aantal in';
    } 

    if(!in_array($category, $allowed_category, true)) {
        $errors[] = 'Kies een geldige categorie';
    }


    // Stap 6: Als er fouten zijn: fouten tonen en stoppen

 
 if ($errors !== []) {
    http_response_code(400);

    echo '<h1>Controleer uw formulier</h1><ul>';

    foreach ($errors as $error) {
        echo '<li>' . $error . '</li>';
    }

    echo '</ul>';

    echo '<a href="' . $base_url . 'public_html/boekenbeheer/edit.php?id=' . $id . '">Terug</a>';

    exit;
}


    // Stap 7: INSERT-query schrijven met placeholders
    $query = '
    INSERT INTO boeken (name, description, category, amount) 
    VALUES (:name, :description, :category, :amount)

    ';


    // Stap 8: Query voorbereiden met prepare()
    $statement = $conn->prepare($query);


    // Stap 9: Echte waarden meegeven en query uitvoeren met execute()
    $statement->execute([
    ":name"=> $name,
    ":description"=> $description,
    ":category"=> $category,
    ":amount"=> $amount,
    ]);


    // Stap 10: Na het opslaan redirecten naar de overzichtspagina

    $confirmation = 'Het is opgeslagen!';

    header('Location: ' .$base_url. 'index.php?confirmation=' . $confirmation);
    exit;
}



if ($action == 'edit') {

    // Stap 1: Databaseverbinding laden
    require_once '../../../config/conn.php';

    // Stap 3: Formuliergegevens ophalen en in variabelen zetten
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        exit('Ongeldig ID');
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');


    $amount = $_POST['amount'] ?? '';


    $category = $_POST['category'] ?? '';

    $allowed_category = [
        'horror', 
        'non-fictie', 
        'thriller', 
        'fictie', 
        'kinderboek', 
        'educatief',
        'fantasy'

    ];

    // Stap 5: Eventuele fouten opslaan in $errors

   $errors = [];

    if ($name == '' || strlen($name) > 100) {
        $errors[] = 'Naam is verplicht en mag maximaal 100 tekens bevatten';
    }

    if($description == '' || strlen($description) > 1000) {
        $errors[] = 'Beschrijving is verplicht en mag maximaal 1000 tekens bevatten';
    }

    if (filter_var($amount, FILTER_VALIDATE_INT) === false || $amount < 0 || $amount > 1000) {
        
        $errors[] = 'Vul een geldig aantal in';
    } 

    if(!in_array($category, $allowed_category, true)) {
        $errors[] = 'Kies een geldige categorie';
    }


    // Stap 6: Als er fouten zijn: fouten tonen en stoppen

 if ($errors !== []) {
    http_response_code(400);

    echo '<h1>Controleer uw formulier</h1><ul>';

    foreach ($errors as $error) {
        echo '<li>' . $error . '</li>';
    }

    echo '</ul>';

    echo '<a href="' . $base_url . 'public_html/boekenbeheer/edit.php?id=' . $id . '">Terug</a>';

    exit;
}

    // Stap 7: Update-query schrijven met placeholders
    $query = '
    UPDATE boeken 
    SET 
        name = :name,
        description = :description,
        category = :category,
        amount = :amount

        WHERE
        id = :id;

    ';


    // Stap 8: Query voorbereiden met prepare()
    $statement = $conn->prepare($query);


    // Stap 9: Echte waarden meegeven en query uitvoeren met execute()
    $statement->execute([
    ":name"=> $name,
    ":description"=> $description,
    ":category"=> $category,
    ":amount"=> $amount,
    ":id" => $id
    ]);


    // Stap 10: Na het opslaan redirecten naar de overzichtspagina


    header('Location: ' .$base_url. 'index.php?updated=');
    exit;



}


if ($action == 'delete') {

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        exit('Ongeldig ID');
    }

    // database verbinding
    require_once'../../../config/conn.php';

    // query
    $query = '
    DELETE FROM boeken
    WHERE id = :id;

    ';
    // prepare

    $statement = $conn->prepare($query);

    // execute

    $statement->execute([

    ":id" => $id

    ]);

    //redirect

     header('Location: ' .$base_url. 'index.php?deleted=');
    exit;


}