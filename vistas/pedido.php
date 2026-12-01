<?php
// vistas/pedido.php
// Confirmacion del pedido: muestra los cursos inscritos y la a la vez la 1.a cuota pagada.

session_start();
require_once '../php/conexion.php';
require_once '../php/helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

// Solo se puede ver un pedido propio
$stmt = $conexion->prepare("SELECT * FROM pedidos WHERE id = :id AND usuario_id = :u");
$stmt->execute([':id' => (int) ($_GET['id'] ?? 0), ':u' => $_SESSION['usuario_id']]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pedido) {
    header("Location: mis-cursos.php");
    exit();
}

// Cursos del pedido con su primera cuota
$stmt = $conexion->prepare(
    "SELECT i.curso, i.horario, i.especialidad, pr.nombre AS profesor, pr.fecha_inicio, pg.monto, pg.estado
     FROM inscripciones i
     LEFT JOIN profesores pr ON pr.id = i.profesor_id
     LEFT JOIN pagos pg ON pg.inscripcion_id = i.id AND pg.numero_cuota = 1
     WHERE i.pedido_id = :id ORDER BY i.id"
);
$stmt->execute([':id' => $pedido['id']]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Pedido confirmado - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'carrito'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Pedido confirmado</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item active">Pedido #<?php echo (int) $pedido['id']; ?></li>
                        </ol>

                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-1"></i>
                            ¡Listo! Tu pedido <strong>#<?php echo (int) $pedido['id']; ?></strong> quedó registrado y ya estás inscrito en los cursos de abajo.
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header"><i class="fas fa-receipt me-1"></i> Detalle del pedido</div>
                            <div class="card-body table-responsive p-0">
                                <table class="table align-middle mb-0">
                                    <thead><tr><th>Curso</th><th>Horario</th><th>Profesor</th><th>Inicio</th><th>1.ª cuota</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($items as $it): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($it['curso']); ?></td>
                                            <td><?php echo htmlspecialchars(etiquetaHorario($it['horario'])); ?></td>
                                            <td><?php echo htmlspecialchars($it['profesor'] ?? 'Por asignar'); ?></td>
                                            <td><?php echo $it['fecha_inicio'] ? htmlspecialchars(formatFechaEs($it['fecha_inicio'])) : '—'; ?></td>
                                            <td>$<?php echo number_format((float) $it['monto'], 2); ?> <span class="badge bg-success"><?php echo ucfirst($it['estado'] ?? ''); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                Total pagado: <strong>$<?php echo number_format((float) $pedido['total'], 2); ?></strong>
                                · Método: <?php echo ucfirst($pedido['metodo_pago']); ?> (simulado)
                                · Fecha: <?php echo htmlspecialchars(substr($pedido['fecha_pedido'], 0, 16)); ?>
                            </div>
                        </div>
                        <a href="mis-cursos.php" class="btn btn-dark"><i class="fas fa-bookmark me-1"></i> Ir a Mis Cursos</a>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-muted small">Copyright &copy; PRISMA Capacitación 2026</div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
    </body>
</html>
