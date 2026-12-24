<?
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["delete"];

    $Query = "DELETE FROM Devices WHERE idD = $id";
    $result = mysqli_query($con, $Query);

    include './index.php';
    exit;
}
?>