<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") { header("Location: productos.php"); }

$cantidades = $_POST['cantidad'];
$precios = $_POST['precio'];
$nombres = $_POST['nombre'];
$totalGeneral = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Resumen de Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1>Resumen de tu Compra</h1>
    <table class="table table-striped mt-4">
        <thead>
            <tr><th>Producto</th><th>Precio Unitario</th><th>Cantidad</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
            <?php 
            foreach($cantidades as $id => $cantidad): 
                if($cantidad > 0):
                    $subtotal = $cantidad * $precios[$id];
                    $totalGeneral += $subtotal;
            ?>
                <tr>
                    <td><?php echo $nombres[$id]; ?></td>
                    <td>$<?php echo $precios[$id]; ?></td>
                    <td><?php echo $cantidad; ?></td>
                    <td>$<?php echo $subtotal; ?></td>
                </tr>
            <?php 
                endif; 
            endforeach; 
            ?>
        </tbody>
    </table>
    
    <div class="alert alert-success text-end">
        <h3>Total a Pagar: $<?php echo $totalGeneral; ?></h3>
    </div>
    
    <a href="productos.php" class="btn btn-secondary">Volver al catálogo</a>
</body>
</html>