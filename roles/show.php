<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require('../class/rutas.php');
require('../class/config.php');
require('../class/session.php');
require('../class/rolModel.php');

$session = new Session();

if (!isset($_SESSION['autenticado']) || $_SESSION['usuario_rol'] !== 'Administrador') {
    header('Location: ' . LOGIN);
    exit;
}

$id = filter_input(INPUT_GET, 'rol', FILTER_VALIDATE_INT);

$rol = null;

if ($id) {
    $rolModel = new RolModel();
    $rol = $rolModel->getRolId($id);
}

$title = 'Rol';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= TITLE . $title ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/funciones.js"></script>
    <link rel="icon" type="image/png" href="../img/favicon.png">

    <!-- 🔧 AJUSTE IMPORTANTE PARA QUE NO LO TAPE EL HEADER -->
    <style>
        body {
            padding-top: 80px; /* 👈 clave para bajar contenido */
            background-color: #f8f9fa;
        }

        .content-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title {
            margin-bottom: 20px;
            font-weight: 600;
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

                <h4 class="page-title"><?= $title ?></h4>

                <?php include('../partials/mensajes.php'); ?>

                <?php if (!empty($rol)): ?>

                    <table class="table table-striped table-hover">
                        <tr>
                            <th style="width: 120px;">ID</th>
                            <td><?= $rol['id'] ?></td>
                        </tr>
                        <tr>
                            <th>Rol</th>
                            <td><?= htmlspecialchars($rol['nombre']) ?></td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2 mt-3">

                        <a href="<?= EDIT_ROL . $id ?>" class="btn btn-success btn-sm">
                            Editar
                        </a>

                        <a href="<?= ROLES ?>" class="btn btn-primary btn-sm">
                            Volver
                        </a>

                        <form name="form" action="<?= DEL_ROL ?>" method="post">
                            <input type="hidden" name="rol" value="<?= $id ?>">
                            <input type="hidden" name="confirm" value="1">

                            <button type="button"
                                    onclick="eliminarRol();"
                                    class="btn btn-warning btn-sm">
                                Eliminar
                            </button>
                        </form>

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