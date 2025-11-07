<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

try{
    if (isset($_POST['joketext'])) {
        updateJoke($pdo, $_POST['id'], $_POST['joketext']);
        header('Location: jokes.php'); 
    } else {
        $joke = getJoke($pdo, $_GET['id']);
        $title = 'Edit Joke';
        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }
}catch(PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';