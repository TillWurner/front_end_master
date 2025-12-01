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
                    <h1>Lista de Clientes</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                        <li class="breadcrumb-item active">Clientes</li>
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
                    <h3 class="card-title">Clientes Registrados</h3>

                    <!-- BOTÓN + PARA CREAR -->
                    <a href="/clients/create" class="btn btn-success btn-sm">
                        <i class="fas fa-plus"></i> Nuevo Cliente
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Activo</th>
                                <th style="width:120px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($clients['data'])): ?>
                                <?php foreach ($clients['data'] as $c): ?>
                                    <tr>
                                        <td><?= $c['clienteId'] ?></td>
                                        <td><?= $c['nombre'] ?></td>
                                        <td><?= $c['email'] ?></td>
                                        <td><?= $c['telefono'] ?></td>
                                        <td><?= $c['activo'] ? 'Sí' : 'No' ?></td>

                                        <td class="text-center">
                                            <!-- VER -->
                                            <a href="/clients/<?= $c['clienteId'] ?>" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- EDITAR -->
                                            <a href="/clients/<?= $c['clienteId'] ?>/edit" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- ELIMINAR -->
                                            <form method="POST" action="/clients/<?= $c['clienteId'] ?>/delete" style="display:inline-block;" onsubmit="return confirm('¿Seguro que quieres eliminar este cliente?');">
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No hay clientes registrados</td>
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
