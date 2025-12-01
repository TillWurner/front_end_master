<?php
$request = $_SERVER['REQUEST_URI'];

////////////////////////////////////////////////////
//                  PRODUCTOS
////////////////////////////////////////////////////

// Listar productos
if ($request === '/products') {
    // Usamos cURL para evitar problemas de SSL
    $ch = curl_init('https://soemdeisbackendgestion-production.up.railway.app/api/Productos');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: text/plain'
    ]);

    // ⚠️ Ignorar SSL (solo desarrollo local)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // No usamos curl_close() en PHP 8.5+
    $products = json_decode($response, true);

    if ($http_code !== 200 || !isset($products['data'])) {
        $products = ['data' => []]; // fallback
    }

    $content = include __DIR__ . '/../resources/views/products/list.php';
}


// Crear producto (form)
elseif ($request === '/products/create') {
    $content = include __DIR__ . '/../resources/views/products/create.php';
}

// Ver producto por ID
elseif (preg_match('#^/products/([0-9]+)$#', $request, $m)) {
    $id = $m[1];

    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Productos/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: text/plain'
    ]);

    // ⚠️ Ignorar SSL (solo desarrollo local)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // No usamos curl_close() en PHP 8.5+

    if ($http_code === 200) {
        $product = json_decode($response, true);
    } else {
        $product = ['data' => null];
    }

    $content = include __DIR__ . '/../resources/views/products/show.php';
}

// Editar producto (form)
elseif (preg_match('#^/products/([0-9]+)/edit$#', $request, $m)) {
    $id = $m[1];

    // Usamos cURL para obtener el producto
    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Productos/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // ⚠️ solo desarrollo local
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Validamos que la respuesta sea correcta
    if ($http_code === 200) {
        $product = json_decode($response, true);
        if (!isset($product['data'])) {
            $product['data'] = null;
        }
    } else {
        $product = ['data' => null];
    }

    $content = include __DIR__ . '/../resources/views/products/edit.php';
}

// Eliminar producto
elseif (preg_match('#^/products/([0-9]+)/delete$#', $request, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $m[1];

    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Productos/$id");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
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

    if ($http_code !== 200 && $http_code !== 204) { // 204 No Content también válido
        echo "<div class='alert alert-danger'>Error al eliminar el producto. HTTP code: $http_code</div>";
        exit;
    }

    header('Location: /products');
    exit;
}



////////////////////////////////////////////////////
//                  CLIENTES
////////////////////////////////////////////////////

// Listar clientes
elseif ($request === '/clients') {
    $ch = curl_init('https://soemdeisbackendgestion-production.up.railway.app/api/Clientes');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $clients = json_decode($response, true);
    if ($http_code !== 200 || !isset($clients['data'])) $clients = ['data' => []];
    $content = include __DIR__ . '/../resources/views/clients/list.php';
}

// Crear cliente (form)
elseif ($request === '/clients/create') {
    $content = include __DIR__ . '/../resources/views/clients/create.php';
}

// Ver cliente por ID
elseif (preg_match('#^/clients/([0-9]+)$#', $request, $m)) {
    $id = $m[1];
    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Clientes/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code === 200) $client = json_decode($response, true);
    else $client = ['data' => null];
    $content = include __DIR__ . '/../resources/views/clients/show.php';
}

// Editar cliente (form)
elseif (preg_match('#^/clients/([0-9]+)/edit$#', $request, $m)) {
    $id = $m[1];
    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Clientes/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code === 200) {
        $client = json_decode($response, true);
        if (!isset($client['data'])) $client['data'] = null;
    } else $client = ['data' => null];
    $content = include __DIR__ . '/../resources/views/clients/edit.php';
}

// Eliminar cliente
elseif (preg_match('#^/clients/([0-9]+)/delete$#', $request, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $m[1];

    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Clientes/$id");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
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

    if ($http_code !== 200 && $http_code !== 204) {
        echo "<div class='alert alert-danger'>Error al eliminar el cliente. HTTP code: $http_code</div>";
        exit;
    }

    header('Location: /clients');
    exit;
}

////////////////////////////////////////////////////
//                  EMPLEADOS
////////////////////////////////////////////////////

// Listar empleados
elseif ($request === '/employees') {
    $ch = curl_init('https://soemdeisbackendgestion-production.up.railway.app/api/Empleados');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $employees = json_decode($response, true);
    if ($http_code !== 200 || !isset($employees['data'])) $employees = ['data' => []];
    $content = include __DIR__ . '/../resources/views/employees/list.php';
}

// Crear empleado (form)
elseif ($request === '/employees/create') {
    $content = include __DIR__ . '/../resources/views/employees/create.php';
}

// Ver empleado por ID
elseif (preg_match('#^/employees/([0-9]+)$#', $request, $m)) {
    $id = $m[1];
    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Empleados/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code === 200) $employee = json_decode($response, true);
    else $employee = ['data' => null];
    $content = include __DIR__ . '/../resources/views/employees/show.php';
}

// Editar empleado (form)
elseif (preg_match('#^/employees/([0-9]+)/edit$#', $request, $m)) {
    $id = $m[1];
    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Empleados/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: text/plain']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code === 200) {
        $employee = json_decode($response, true);
        if (!isset($employee['data'])) $employee['data'] = null;
    } else $employee = ['data' => null];
    $content = include __DIR__ . '/../resources/views/employees/edit.php';
}

// Eliminar empleado
elseif (preg_match('#^/employees/([0-9]+)/delete$#', $request, $m) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $m[1];

    $ch = curl_init("https://soemdeisbackendgestion-production.up.railway.app/api/Empleados/$id");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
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

    if ($http_code !== 200 && $http_code !== 204) {
        echo "<div class='alert alert-danger'>Error al eliminar el empleado. HTTP code: $http_code</div>";
        exit;
    }

    header('Location: /employees');
    exit;
}

////////////////////////////////////////////////////
//                    DASHBOARD
////////////////////////////////////////////////////

elseif ($request == '/' || $request == '/dashboard') {
    $content = "<h1>Bienvenido al Dashboard</h1>";
    include __DIR__ . '/../resources/views/layout.php';
}

////////////////////////////////////////////////////
//                     404
////////////////////////////////////////////////////
else {
    http_response_code(404);
    $content = "<h1>404 - Página no encontrada</h1>";
    include __DIR__ . '/../resources/views/layout.php';
}
