<?php 
//include 'connect.php';
//search filter
    // echo "hhhhhh";
    // echo $_GET['test'];
    $QueryDevicesSearch = "SELECT d.Nom,d.Etat,d.Numero_serie,d.Id,l.Nom AS Lieu FROM Devices d INNER JOIN Locations l ON d.Id_Locations = l.Id WHERE 1=1";

    // var_dump($row);
    // var_dump($_POST['btnSubmit']);
    // var_dump($_POST['search']);
    // var_dump($_POST['etat']);
    // echo "hhhhhh";
    // if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $etat = trim($_GET['etat'] ?? '');
        $nom = trim($_GET['search'] ?? '');
        if (!empty($nom) && !empty($etat)) {
            $QueryDevicesSearch .= " AND d.Nom LIKE '$nom%' AND Etat = '$etat' ";
        }else if(empty($nom) && !empty($etat)){
            $QueryDevicesSearch .= " AND d.Etat = '$etat' ";
        }else if(!empty($nom) && empty($etat)){
            $QueryDevicesSearch .= " AND  d.Nom LIKE '$nom%' ";
        }
        // var_dump($rowDevicesF);
        // header("Location:devices.php");
        // echo $QueryDevicesSearch;
    // }
    // echo $nom;
    // echo $etat;
    // echo $QueryDevicesSearch;
    
    $resultDevicesF = mysqli_query($con,$QueryDevicesSearch);
    // $rowDevices = mysqli_fetch_all($resultDevices);
    $rowDevicesF = mysqli_fetch_all($resultDevicesF, MYSQLI_ASSOC);
    // var_dump($rowDevicesF);

    // echo $etat;
    
//}
// $QueryDevices = "SELECT Nom,Etat FROM Devices  WHERE Nom LIKE '' OR Etat LIKE '' ORDER BY Etat";
// $resultDevices = mysqli_query($con,$QueryDevices);
// $rowDevices = mysqli_fetch_all($resultDevices);
?>
