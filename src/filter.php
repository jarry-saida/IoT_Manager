<?php 
//include 'connect.php';
//search filter
    // echo "hhhhhh";
    // echo $_GET['test'];
    $QueryDevicesSearch = "SELECT Nom,Etat,Numero_serie FROM Devices";
    // var_dump($_POST['btnSubmit']);
    // var_dump($_POST['search']);
    // var_dump($_POST['etat']);
    // echo "hhhhhh";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $etat = trim($_POST['etat'] ?? '');
        $nom = trim($_POST['search'] ?? '');
        if (!empty($nom) && !empty($etat)) {
            $QueryDevicesSearch .= " WHERE Nom LIKE '$nom%' AND Etat = '$etat' ";
        }else if(empty($nom) && !empty($etat)){
            $QueryDevicesSearch .= " WHERE Etat = '$etat' ";
        }else if(!empty($nom) && empty($etat)){
            $QueryDevicesSearch .= " WHERE  Nom LIKE '$nom%' ";
        }
        // var_dump($rowDevicesF);
        // header("Location:devices.php");
        // echo $QueryDevicesSearch;
    }
    // echo $nom;
    // echo $etat;
    // echo $QueryDevicesSearch;
    
    $resultDevicesF = mysqli_query($con,$QueryDevicesSearch);
    // $rowDevices = mysqli_fetch_all($resultDevices);
    $rowDevicesF = mysqli_fetch_all($resultDevicesF, MYSQLI_ASSOC);
    // echo $etat;
    
//}
// $QueryDevices = "SELECT Nom,Etat FROM Devices  WHERE Nom LIKE '' OR Etat LIKE '' ORDER BY Etat";
// $resultDevices = mysqli_query($con,$QueryDevices);
// $rowDevices = mysqli_fetch_all($resultDevices);
?>
