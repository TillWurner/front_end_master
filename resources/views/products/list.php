<?php
// Generamos el contenido primero en una variable
ob_start();
?>
<!-- Content Wrapper. Contenido principal -->
<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Lista de Productos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                        <li class="breadcrumb-item active">Productos</li>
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
                    <h3 class="card-title">Productos Registrados</h3>

                    <!-- BOTÓN + PARA CREAR -->
                    <a href="/products/create" class="btn btn-success btn-sm">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Activo</th>
                                <th style="width:120px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($products['data'])): ?>
                                <?php foreach ($products['data'] as $p): ?>
                                    <tr>
                                        <td><?= $p['productoId'] ?></td>
                                        <td><?= $p['codigo'] ?></td>
                                        <td><?= $p['nombre'] ?></td>
                                        <td><?= $p['categoria'] ?></td>
                                        <td>$ <?= number_format($p['precioUnitario'], 2) ?></td>
                                        <td><?= $p['stockActual'] ?></td>
                                        <td><?= $p['activo'] ? 'Sí' : 'No' ?></td>

                                      <td class="text-center">

                                            <!-- VER -->
                                            <a href="/products/<?= $p['productoId'] ?>" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                                                        
                                            <!-- EDITAR -->
                                            <a href="/products/<?= $p['productoId'] ?>/edit" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                                                        
                                            <!-- ELIMINAR -->
                                            <form method="POST" action="/products/<?= $p['productoId'] ?>/delete" style="display:inline-block;" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                                                        
                                        </td>

                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No hay productos registrados</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
