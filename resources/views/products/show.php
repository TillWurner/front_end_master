<?php
ob_start();

// Verificamos si $product viene definido desde web.php
if (!isset($product) || empty($product['data'])) {
    $message = "<div class='alert alert-danger'>Producto no encontrado o error al consultar la API.</div>";
    $productData = null;
} else {
    $productData = $product['data'];
    $message = '';
}
?>

<!-- Content Wrapper. Contenido principal -->
<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detalle del Producto</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="/products">Productos</a></li>
                        <li class="breadcrumb-item active">Detalle</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTENIDO -->
    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Producto: <?= $productData['nombre'] ?? '' ?></h3>
                    <a href="/products" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    <?= $message ?>

                    <?php if ($productData): ?>
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <td><?= $productData['productoId'] ?></td>
                            </tr>
                            <tr>
                                <th>Código</th>
                                <td><?= $productData['codigo'] ?></td>
                            </tr>
                            <tr>
                                <th>Nombre</th>
                                <td><?= $productData['nombre'] ?></td>
                            </tr>
                            <tr>
                                <th>Descripción</th>
                                <td><?= $productData['descripcion'] ?></td>
                            </tr>
                            <tr>
                                <th>Categoría</th>
                                <td><?= $productData['categoria'] ?></td>
                            </tr>
                            <tr>
                                <th>Precio Unitario</th>
                                <td>$ <?= number_format($productData['precioUnitario'], 2) ?></td>
                            </tr>
                            <tr>
                                <th>Stock Actual</th>
                                <td><?= $productData['stockActual'] ?></td>
                            </tr>
                            <tr>
                                <th>Activo</th>
                                <td><?= $productData['activo'] ? 'Sí' : 'No' ?></td>
                            </tr>
                        </table>

                        <div class="mt-3">
                            <a href="/products/<?= $productData['productoId'] ?>/edit" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>

                            <form method="POST" action="/products/<?= $productData['productoId'] ?>/delete" 
                                  style="display:inline-block;" 
                                  onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">No se puede mostrar la información del producto.</div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
