<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

require('../class/rutas.php');
require('../class/config.php');
require('../class/especialidadModel.php');

if (!isset($_SESSION['autenticado']) || $_SESSION['usuario_rol'] !== 'Administrador') {
    header('Location: ' . LOGIN);
    exit;
}

$id = filter_input(INPUT_GET, 'especialidad', FILTER_VALIDATE_INT);

$especialidad = null;

if ($id) {
    $model = new EspecialidadModel();
    $especialidad = $model->getEspecialidadId($id);
}

$title = 'Especialidades';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= TITLE . $title ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="../img/favicon.png">

    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }

        .content-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title {
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<header>
    <?php include('../partials/menu.php'); ?>
</header>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="content-box">

                <h4 class="page-title">
                    <?= $title ?>

                    <a href="<?= ADD_ESPECIALIDAD ?>"
                       class="btn btn-success btn-sm float-end">
                        Nueva Especialidad
                    </a>
                </h4>

                <?php include('../partials/mensajes.php'); ?>

                <?php if (!empty($especialidad)): ?>

                    <table class="table table-striped table-hover">
                        <tr>
                            <th style="width: 120px;">ID</th>
                            <td><?= $especialidad['id'] ?></td>
                        </tr>
                        <tr>
                            <th>Especialidad</th>
                            <td><?= htmlspecialchars($especialidad['nombre']) ?></td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2 mt-3">

                        <a href="<?= EDIT_ESPECIALIDAD . $id ?>" class="btn btn-success btn-sm">
                            Editar
                        </a>

                        <a href="<?= ESPECIALIDADES ?>" class="btn btn-primary btn-sm">
                            Volver
                        </a>

                    </div>

                <?php else: ?>

                    <div class="alert alert-info">
                        No hay datos disponibles
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>