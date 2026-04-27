<?php
    #instrucciones que nos permiten ver errores en tiempos de ejecucion
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    #llamada al archivo que contiene las rutas del sistema
    require('../class/rutas.php');
    require('../class/config.php');
    require('../class/session.php');
    require('../class/reservaModel.php');

    $session = new Session;
    $reserva = new ReservaModel;
    $reservas = $reserva->getReservas();

    //print_r($roles);exit;

    $title = 'Reservas';
    $buscar = $_GET['buscar'] ?? null;

    if ($buscar) {
        $reservas = $reserva->buscarReservas($buscar);
    } else {
        $reservas = $reserva->getReservas();
    }

    $hoy = new DateTime();
    $reservasActuales = [];
    $reservasHistorial = [];

    foreach ($reservas as $r) {
        $fechaReserva = new DateTime($r['fecha']);

        if ($fechaReserva >= $hoy->setTime(0,0,0)) {
            $reservasActuales[] = $r;
        } else {
            $reservasHistorial[] = $r;
        }
    }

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<style>
    /* ===== BASE ===== */
    body {
        min-height: 100vh;
        padding-top: 90px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    /* ===== CARD ===== */
    .glass-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 8px 32px rgba(0,0,0,0.25);
    }

    /* ===== TEXTOS ===== */
    h4 {
        color: white;
        font-weight: 600;
    }

    /* ===== TABLAS ===== */
    .table {
        color: white;
    }

    .table thead {
        background: rgba(255,255,255,0.18);
    }

    .table-hover tbody tr:hover {
        background: rgba(255,255,255,0.12);
    }

    /* ===== BOTONES ===== */
    .btn-outline-success {
        border-radius: 10px;
        padding: 4px 12px;
    }

    /* ===== BUSCADOR ===== */
    .search-box {
        background: rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 5px;
        backdrop-filter: blur(8px);
    }

    .search-box .form-control {
        background: transparent;
        color: white;
        box-shadow: none;
    }

    .search-box .form-control::placeholder {
        color: #ddd;
    }

    /* ===== HISTORIAL (ARREGLADO) ===== */
    .historial-row {
        color: rgba(255,255,255,0.9);
        opacity: 0.75;
        transition: 0.2s;
    }

    .historial-row:hover {
        opacity: 1;
        background: rgba(255,255,255,0.15);
    }

    /* ===== TABS ===== */
    .nav-tabs {
        border-bottom: none;
    }

    .nav-tabs .nav-link {
        color: white;
        border: none;
        border-radius: 10px;
        margin-right: 5px;
        background: rgba(255,255,255,0.12);
        transition: 0.2s;
    }

    .nav-tabs .nav-link.active {
        background: rgba(255,255,255,0.28);
        font-weight: 600;
    }

    .nav-tabs .nav-link:hover {
        background: rgba(255,255,255,0.2);
    }

    /* ===== INDICADORES VISUALES ===== */
    #actuales .table tr {
        border-left: 4px solid #00ffcc;
    }

    #historial .table tr {
        border-left: 4px solid rgba(255,255,255,0.4);
    }

    /* ===== 📱 MOBILE ===== */
    @media (max-width: 768px) {

        .glass-card {
            border-radius: 15px;
            padding: 15px !important;
        }

        /* ocultar header */
        .table thead {
            display: none;
        }

        .table,
        .table tbody,
        .table tr,
        .table td {
            display: block;
            width: 100%;
        }

        .table tr {
            margin-bottom: 12px;
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 12px;
        }

        .historial-row {
            background: rgba(255,255,255,0.1) !important;
        }

        .table td {
            text-align: left;
            padding: 10px;
            padding-left: 50%;
            position: relative;
            font-size: 13px;
        }

        .table td::before {
            position: absolute;
            left: 10px;
            top: 10px;
            width: 45%;
            font-weight: 600;
            color: #bbb;
            font-size: 12px;
        }

        .table td:nth-of-type(1)::before { content: "Creación"; }
        .table td:nth-of-type(2)::before { content: "Profesional"; }
        .table td:nth-of-type(3)::before { content: "Especialidad"; }
        .table td:nth-of-type(4)::before { content: "Fecha"; }
        .table td:nth-of-type(5)::before { content: "Horario"; }

        /* header responsive */
        .d-flex {
            flex-direction: column;
            align-items: stretch !important;
            gap: 10px;
        }

        .btn {
            width: 100%;
        }

        /* tabs vertical */
        .nav-tabs {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-tabs .nav-link {
            width: 100%;
            text-align: center;
        }
    }
</style>
<body>

    <header>
        <?php include('../partials/menu.php'); ?>
        <?php include('../partials/mensajes.php'); ?>
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="container mt-3 px-2">

        <div class="glass-card p-3 p-md-4 w-100 mx-auto">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><?= $title ?></h4>
                <a href="<?= ADD_PACIENTE ?>" class="btn btn-success btn-sm">
                    + Nuevo Paciente
                </a>
            </div>

            <?php include('../partials/mensajes.php'); ?>

            <?php if(!empty($reservas)): ?>
                <form method="GET" class="mb-3">
                    <div class="input-group search-box">
                        <span class="input-group-text bg-transparent border-0 text-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input 
                            type="text" 
                            name="buscar" 
                            class="form-control border-0"
                            placeholder="Buscar paciente, profesional o especialidad..."
                            value="<?= $_GET['buscar'] ?? '' ?>"
                        >

                        <button class="btn btn-primary px-3" type="submit">
                            Buscar
                        </button>

                        <a href="?" class="btn btn-outline-light px-3">
                            Limpiar
                        </a>

                    </div>
                </form>
                <div class="table-responsive">
                    <ul class="nav nav-tabs mb-3" id="tabsReservas" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#actuales">
                                Reservas Activas
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#historial">
                                Historial
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- ✅ ACTIVAS -->
                        <div class="tab-pane fade show active" id="actuales">

                            <?php if(!empty($reservasActuales)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Fecha Creacion</th>
                                            <th>Profesional</th>
                                            <th>Especialidad</th>
                                            <th>Fecha</th>
                                            <th>Horario</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($reservasActuales as $reserva): ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= SHOW_RESERVA . $reserva['id']; ?>" class="text-white text-decoration-none">
                                                        <?= (new DateTime($reserva['created_at']))->format('d-m-Y H:i'); ?>
                                                    </a>
                                                </td>

                                                <td><?= $reserva['nombreEmpleado']; ?></td>
                                                <td><?= $reserva['especialidad']; ?></td>

                                                <td><?= (new DateTime($reserva['fecha']))->format('d-m-Y'); ?></td>

                                                <td><?= $reserva['horario']; ?></td>

                                                <td>
                                                <?php if ($_SESSION['usuario_rol'] === 'Administrador'): ?>
                                                    <a href="<?= DELETE_RESERVA . $reserva['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Eliminar?');">
                                                        Eliminar
                                                    </a>
                                                <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                                <p class="text-white">No hay reservas activas</p>
                            <?php endif; ?>

                        </div>

                        <!-- 📜 HISTORIAL -->
                        <div class="tab-pane fade" id="historial">

                            <?php if(!empty($reservasHistorial)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Fecha Creacion</th>
                                            <th>Profesional</th>
                                            <th>Especialidad</th>
                                            <th>Fecha</th>
                                            <th>Horario</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($reservasHistorial as $reserva): ?>
                                            <tr class="historial-row">
                                                <td><?= (new DateTime($reserva['created_at']))->format('d-m-Y H:i'); ?></td>
                                                <td><?= $reserva['nombreEmpleado']; ?></td>
                                                <td><?= $reserva['especialidad']; ?></td>
                                                <td><?= (new DateTime($reserva['fecha']))->format('d-m-Y'); ?></td>
                                                <td><?= $reserva['horario']; ?></td>

                                                <td>
                                                    <?php if ($_SESSION['usuario_rol'] === 'Administrador'): ?>
                                                        <a href="<?= DELETE_RESERVA . $reserva['id']; ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Eliminar esta reserva del historial?');">
                                                            Eliminar
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                                <p class="text-white">No hay historial de reservas</p>
                            <?php endif; ?>

                        </div>

                    </div>
                </div>

            <?php else: ?>
                <p class="text-white text-center">No hay reservas registradas</p>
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