<?
// echo "hhhhhh";
include 'connect.php';

$id_delete = $_POST['id'];
// echo $id_delete;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sqlDelete = "DELETE FROM Devices d WHERE d.Id = $id_delete ";
    $resultDelete = mysqli_query($con,$sqlDelete);
    // echo $sqlDelete;
    // var_dump($rowDelete);
    header("Location:devices.php");

}
?>