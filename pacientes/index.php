<?php
    #instrucciones que nos permiten ver errores en tiempos de ejecucion
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    #llamada al archivo que contiene las rutas del sistema
    require('../class/rutas.php');
    require('../class/config.php');
    require('../class/session.php');
    require('../class/pacienteModel.php');

    $session = new Session;
    $paciente = new PacienteModel;
    //$pacientes = $paciente->getPacientes();
    if (isset($_GET['buscar']) && $_GET['buscar'] != '') {
        $buscar = trim($_GET['buscar']);
        $pacientes = $paciente->buscarPacientes($buscar);
    } else {
        $pacientes = $paciente->getPacientes();
    }
    //print_r($roles);exit;

    $title = 'Pacientes';


?>
<?php if(isset($_SESSION['autenticado'])): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo TITLE . $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-uWxY/CJNBR+1zjPWmfnSnVxwRheevXITnMqoEIeG1LJrdI0GlVs/9cVSyPYXdcSF" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-kQtW33rZJAHjgefvhyyzcGF3C5TFyBQBA13V1RKPf4uH+bwyzQxZ6CmMZHmNBEfJ" crossorigin="anonymous"></script>
    <link rel="icon" type="image/png" href="../img/favicon.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
</head>
<style>

body {
    color: #e2e8f0;
    background: #1e293b;
    padding-top: 90px;
}


/* Contenedor */
.container-fluid {
    padding-top: 30px;
}


/* Títulos */
h4 {
    color: #f8fafc;
    margin-bottom: 20px;
}


/* Tarjeta de tabla */
.card {
    background: #0f172a;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #334155;
}


/* Tabla */
.table {
    margin-bottom: 0;
    color: #e2e8f0;
    background: transparent;
}


.table thead {
    background: #020617;
    color: #f8fafc;
}


.table th {
    padding: 15px;
    border-bottom: 1px solid #334155 !important;
}


.table td {
    padding: 14px;
    border-top: 1px solid #334155;
    color: #cbd5e1;
}


/* Hover */
.table-hover tbody tr:hover {
    background: #334155;
    color: #fff;
}


/* Links */
.table a {
    color: #38bdf8;
    text-decoration: none;
}


.table a:hover {
    color: #7dd3fc;
}


/* Botón nuevo */
.btn-success {
    background: #22c55e;
    border-color: #22c55e;
    color: #052e16;
}


.btn-success:hover {
    background: #16a34a;
    border-color: #16a34a;
}


/* Botón ver */
.btn-outline-primary {
    border-color: #38bdf8;
    color: #38bdf8;
}


.btn-outline-primary:hover {
    background: #38bdf8;
    color: #0f172a;
}


/* Badges previsión */
.badge {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
}


/* Inputs búsqueda */
.input-group input {
    background:#0f172a;
    color:#fff;
    border:1px solid #334155;
}


.input-group input::placeholder {
    color:#94a3b8;
}


.input-group input:focus {
    background:#0f172a;
    color:white;
    border-color:#38bdf8;
    box-shadow:none;
}


</style>
<body>
    <header>
        <!-- llamada a archivo de menu -->
        <?php include('../partials/menu.php'); ?>
    </header>
    <div class="container-fluid">
        <div class="col-md-6 offset-md-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">
                    <?php echo $title; ?>
                </h4>

                <a href="<?php echo ADD_PACIENTE; ?>" class="btn btn-success btn-sm shadow-sm">
                    <i class="bi bi-person-plus"></i> Nuevo Paciente
                </a>
            </div>
                        <?php include('../partials/mensajes.php'); ?>

            <?php if(!empty($pacientes)): ?>
                <form method="GET" class="mb-3">
                    <div class="input-group">

                        <input 
                            type="text" 
                            name="buscar" 
                            class="form-control" 
                            placeholder=" Buscar por nombre o RUT..."
                            value="<?= $_GET['buscar'] ?? '' ?>"
                        >

                        <button class="btn btn-outline-info" type="submit">
                            Buscar
                        </button>

                        <?php if (!empty($_GET['buscar'])): ?>
                            <a href="index.php" class="btn btn-outline-secondary">
                                 Limpiar
                            </a>
                        <?php endif; ?>

                    </div>
                </form>
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>RUT</th>
                                    <th>Nombre</th>
                                    <th>Previsión</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php foreach($pacientes as $paciente): ?>

                                <tr>

                                    <td>
                                        <a href="<?php echo SHOW_PACIENTE . $paciente['id']; ?>" 
                                        class="text-decoration-none fw-bold">
                                            <?php echo $paciente['rut']; ?>
                                        </a>
                                    </td>


                                    <td>
                                        <a href="<?php echo SHOW_PACIENTE . $paciente['id']; ?>" 
                                        class="text-decoration-none">
                                            <?php echo $paciente['nombre']; ?>
                                        </a>
                                    </td>


                                    <td>
                                        <?php if ($paciente['fonasa'] == 1): ?>

                                            <span class="badge bg-success">
                                                Fonasa
                                            </span>

                                        <?php elseif ($paciente['fonasa'] == 2): ?>

                                            <span class="badge bg-primary">
                                                Isapre
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                Particular
                                            </span>

                                        <?php endif; ?>
                                    </td>


                                    <td class="text-center">

                                        <a href="<?php echo SHOW_PACIENTE . $paciente['id']; ?>"
                                        class="btn btn-outline-primary btn-sm">
                                            Ver
                                        </a>
                                        <a href="#" 
                                        class="btn btn-outline-danger btn-sm"
                                        onclick="eliminarPaciente(<?php echo $paciente['id']; ?>)">
                                            Eliminar
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>
                </div>
            <?php else: ?>
                <p class="text-info">No hay pacientes registrados</p>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>
<?php else: ?>
    <?php
        header('Location: ' . LOGIN);
    ?>
<?php endif; ?>
<script>

function eliminarPaciente(id) {

    Swal.fire({
        title: '¿Estás seguro?',
        text: "¿Seguro que deseas eliminar este paciente?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = "delete.php?id=" + id;
        }

    });

}

</script>