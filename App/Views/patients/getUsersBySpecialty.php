<?php
require_once '../../Models/UserModel.php';

if (isset($_GET['specialtyId'])) {
    $specialtyId = $_GET['specialtyId'];
    $userModel = new UserModel();
    $users = $userModel->findBySpecialty($specialtyId);
    echo json_encode($users);
}
?>