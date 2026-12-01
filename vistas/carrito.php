<?php
// vistas/carrito.php
// Carrito del estudiante: lista los cursos elegidos y permite confirmar el pedido correspondiente.

session_start();
require_once '../php/conexion.php';
require_once '../php/helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$carrito = $_SESSION['carrito'] ?? [];
$total   = PRECIO_MENSUAL * count($carrito);

// Mensaje segun el estado que llega por la URL
$mensaje = '';
$tipo = 'success';
switch ($_GET['status'] ?? '') {
    case 'agregado':      $mensaje = 'Curso agregado al carrito.'; break;
    case 'quitado':       $mensaje = 'Curso quitado del carrito.'; break;
    case 'vaciado':       $mensaje = 'El carrito quedó vacío.'; break;
    case 'ya_en_carrito': $mensaje = 'Ese curso ya está en tu carrito.'; $tipo = 'warning'; break;
    case 'vacio':         $mensaje = 'Tu carrito está vacío.'; $tipo = 'warning'; break;
    case 'sin_metodo':    $mensaje = 'Elige un método de pago.'; $tipo = 'warning'; break;
    case 'error':
        $mensaje = $_SESSION['carrito_error'] ?? 'No se pudo confirmar el pedido.';
        unset($_SESSION['carrito_error']);
        $tipo = 'danger';
        break;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Mi Carrito - Sistema Prisma</title>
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
                        <h1 class="mt-4">Mi Carrito</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item active">Carrito</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($carrito)): ?>
                        <div class="card shadow-sm mb-4">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                                <p class="mb-3">Tu carrito está vacío. Elige un curso y pulsa «Agregar al carrito».</p>
                                <a href="../index.php" class="btn btn-dark">Ver cursos disponibles</a>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="card shadow-sm mb-4">
                            <div class="card-header"><i class="fas fa-shopping-cart me-1"></i> Cursos en el carrito (<?php echo count($carrito); ?>)</div>
                            <div class="card-body table-responsive p-0">
                                <table class="table align-middle mb-0">
                                    <thead><tr><th>Curso</th><th>Horario</th><th>Especialidad</th><th>Cuota mensual</th><th class="text-end">Acción</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($carrito as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['curso']); ?></td>
                                            <td><?php echo htmlspecialchars(etiquetaHorario($item['horario'])); ?></td>
                                            <td><?php echo htmlspecialchars($item['especialidad']); ?></td>
                                            <td>$<?php echo number_format(PRECIO_MENSUAL, 2); ?></td>
                                            <td class="text-end">
                                                <form action="../php/carrito.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="accion" value="quitar">
                                                    <input type="hidden" name="curso" value="<?php echo htmlspecialchars($item['curso']); ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i> Quitar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Checkout: pago simulado de la 1.a cuota -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header"><i class="fas fa-credit-card me-1"></i> Confirmar pedido</div>
                            <div class="card-body">
                                <p class="mb-2">Hoy pagas la <strong>primera cuota</strong> de cada curso. Las demás cuotas mensuales de $<?php echo number_format(PRECIO_MENSUAL, 2); ?> se pagan en la administración del centro.</p>
                                <h4 class="mb-3">Total a pagar hoy: $<?php echo number_format($total, 2); ?></h4>
                                <form action="../php/checkout.php" method="POST">
                                    <div class="mb-3">
                                        <div class="form-check"><input class="form-check-input" type="radio" name="metodo_pago" id="mTarjeta" value="tarjeta" required><label class="form-check-label" for="mTarjeta">Tarjeta (pago simulado)</label></div>
                                        <div class="form-check"><input class="form-check-input" type="radio" name="metodo_pago" id="mTransf" value="transferencia"><label class="form-check-label" for="mTransf">Transferencia (pago simulado)</label></div>
                                        <div class="form-text">Es un pago de práctica: no se piden datos de tarjeta ni se cobra dinero real.</div>
                                    </div>
                                    <button type="submit" class="btn btn-dark px-4 fw-bold"><i class="fas fa-check me-2"></i> Confirmar pedido y pagar</button>
                                </form>
                                <form action="../php/carrito.php" method="POST" class="mt-2" onsubmit="return confirm('¿Vaciar el carrito?');">
                                    <input type="hidden" name="accion" value="vaciar">
                                    <button type="submit" class="btn btn-link text-danger p-0">Vaciar carrito</button>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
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
