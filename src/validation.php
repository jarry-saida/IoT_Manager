<?php 
include 'connect.php';
session_start();
$QueryDevices = "SELECT d.Nom,d.Numero_serie,d.Etat,l.Nom  FROM Devices d INNER JOIN Locations l ON d.Id_Locations = l.Id ";
$resultDevices = mysqli_query($con,$QueryDevices);
$rowDevices = mysqli_fetch_all($resultDevices);
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // var_dump($_POST['btnAjouter']);
    // $ereur = "champ invalide";
    if (empty($_POST['nom'])) {
        // var_dump($_POST['btnAjouter']);
        $_SESSION['erreurNom'] = 'nom invalid';
        header('Location:create.php');
    }
    if (empty($_POST['numero_serie'])) {
        $_SESSION['erreurNS'] = 'numéro de serie invalid!';
        header('Location:create.php');
    }
    if (empty($_POST['etat'])) {
        $_SESSION['erreurEt'] = 'choisir un champ!';
        header('Location:create.php');
    }
    if (empty($_POST['id_location'])) {
        $_SESSION['erreurLo'] = 'choisir un champ!';
        header('Location:create.php');
        exit();
    }
    // var_dump($_POST['numero_serie']);
    $nom = $_POST['nom'];
    // var_dump($nom);
    $numero = $_POST['numero_serie'];
    // var_dump($numero);
    $etat = $_POST['etat'];
    // var_dump($etat);
    $id_Lo = $_POST['id_location'];
    // var_dump($id_Lo);
    $sql = "INSERT INTO Devices (Nom, Numero_serie, Etat, Id_Locations) VALUES ('$nom', '$numero', '$etat', $id_Lo)";
    
    mysqli_query($con,$sql);
    header('Location:devices.php');
}
?>