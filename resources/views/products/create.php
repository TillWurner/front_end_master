<?php
ob_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'codigo' => $_POST['codigo'],
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'categoria' => $_POST['categoria'],
        'precioUnitario' => (float)$_POST['precioUnitario'],
        'stockActual' => (int)$_POST['stockActual'],
    ];

    $ch = curl_init('https://soemdeisbackendgestion-production.up.railway.app/api/Productos');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: text/plain'
    ]);

    // ⚠️ Ignorar verificación SSL (solo desarrollo)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // No usamos curl_close() en PHP 8.5+

    $res = json_decode($response, true);

    if ((int)$http_code === 201 && isset($res['success']) && $res['success']) {
        $message = "<div class='alert alert-success'>Producto registrado correctamente. ID: {$res['data']['productoId']}</div>";
    } else {
        $errorMsg = $res['message'] ?? 'Error desconocido al registrar';
        $message = "<div class='alert alert-danger'>No se pudo registrar el producto: $errorMsg</div>";
    }
}
?>




<!-- Content Wrapper. Contenido principal -->
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Registrar Producto</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Nuevo Producto</h3>
                </div>

                <div class="card-body">
                    <?= $message ?>

                    <form method="POST">
                        <div class="form-group">
                            <label>Código</label>
                            <input type="text" name="codigo" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Categoría</label>
                            <input type="text" name="categoria" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Precio Unitario</label>
                            <input type="number" step="0.01" name="precioUnitario" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Stock Actual</label>
                            <input type="number" name="stockActual" class="form-control" required>
                        </div>

                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" id="activo" name="activo" checked>
                            <label class="form-check-label" for="activo">Activo</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="/products" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>

        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
