<?php
ob_start();

// Verificamos si hay producto válido
if (!isset($product['data']) || !$product['data']) {
    echo "<div class='alert alert-danger'>Producto no encontrado o error al consultar la API.</div>";
    return;
}

// Inicializamos $p con los datos del producto
$p = $product['data'];

// Mensaje para mostrar
$message = '';

// Si el formulario fue enviado, hacemos el PUT al API
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'codigo' => $_POST['codigo'] ?? '',
        'nombre' => $_POST['nombre'] ?? '',
        'descripcion' => $_POST['descripcion'] ?? '',
        'categoria' => $_POST['categoria'] ?? '',
        'precioUnitario' => isset($_POST['precioUnitario']) ? (float)$_POST['precioUnitario'] : 0,
        'stockActual' => isset($_POST['stockActual']) ? (int)$_POST['stockActual'] : 0,
        'activo' => isset($_POST['activo']) ? true : false,
    ];

    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Productos/{$p['productoId']}");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: text/plain'
    ]);

    // ⚠️ Ignorar SSL en desarrollo local
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $res = json_decode($response, true);

    if ($http_code === 200 && isset($res['success']) && $res['success']) {
        $message = "<div class='alert alert-success'>Producto actualizado correctamente.</div>";
        // Actualizamos $p con los nuevos datos
        $p = $res['data'] ?? $p;
    } else {
        $errorMsg = $res['message'] ?? 'Error desconocido al actualizar';
        $message = "<div class='alert alert-danger'>No se pudo actualizar el producto: $errorMsg</div>";
    }
}

// Función helper para evitar warnings en htmlspecialchars
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Editar Producto</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Editar Producto: <?= e($p['nombre']) ?></h3>
                </div>

                <div class="card-body">
                    <?= $message ?>

                    <form method="POST">
                        <div class="form-group">
                            <label>Código</label>
                            <input type="text" name="codigo" class="form-control" required value="<?= e($p['codigo']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required value="<?= e($p['nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"><?= e($p['descripcion']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Categoría</label>
                            <input type="text" name="categoria" class="form-control" value="<?= e($p['categoria']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Precio Unitario</label>
                            <input type="number" step="0.01" name="precioUnitario" class="form-control" required value="<?= e($p['precioUnitario']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Stock Actual</label>
                            <input type="number" name="stockActual" class="form-control" required value="<?= e($p['stockActual']) ?>">
                        </div>

                        <div class="form-check mb-2">
                            <input type="checkbox" class="form-check-input" id="activo" name="activo" <?= !empty($p['activo']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activo">Activo</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Actualizar</button>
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
