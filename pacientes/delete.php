<!DOCTYPE html>
<html>
<head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    
<?php

error_reporting(E_ALL);
ini_set('display_errors','1');

require('../class/rutas.php');
require('../class/config.php');
require('../class/session.php');
require('../class/pacienteModel.php');


$paciente = new PacienteModel();


if(isset($_GET['id'])){

    $resultado = $paciente->eliminar($_GET['id']);

    if (!$resultado) {
        echo "
        <script>
            Swal.fire({
                icon:'error',
                title:'No se puede eliminar',
                text:'Este paciente tiene reservas asociadas'
            }).then(()=>{
                window.location='index.php';
            });
        </script>";
        exit;
    }

}


header("Location: index.php");
exit;


