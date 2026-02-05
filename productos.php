<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'cliente') {
    header("Location: index.php"); exit();
}

$productos = [
    ['id' => 0, 'nombre' => 'Laptop Gamer', 'precio' => 15000, 'img' => 'https://via.placeholder.com/150'],
    ['id' => 1, 'nombre' => 'Mouse USB', 'precio' => 200, 'img' => 'https://via.placeholder.com/150'],
    ['id' => 2, 'nombre' => 'Teclado Mecánico', 'precio' => 800, 'img' => 'https://via.placeholder.com/150'],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Catálogo de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h1>Catálogo de Productos</h1>
        <a href="index.php" class="btn btn-danger">Cerrar Sesión</a>
    </div>

    <form action="total.php" method="POST">
        <div class="row">
            <?php foreach($productos as $index => $prod): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <img src="<?php echo $prod['img']; ?>" class="card-img-top" alt="producto">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $prod['nombre']; ?></h5>
                            <p class="card-text">Precio: $<?php echo $prod['precio']; ?></p>
                            <p class="text-success">Existencias: 10</p>
                            
                            <label>Cantidad a comprar:</label>
                            <input type="number" name="cantidad[<?php echo $index; ?>]" value="0" min="0" max="10" class="form-control">
                            <input type="hidden" name="precio[<?php echo $index; ?>]" value="<?php echo $prod['precio']; ?>">
                            <input type="hidden" name="nombre[<?php echo $index; ?>]" value="<?php echo $prod['nombre']; ?>">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn btn-success btn-lg w-100 mt-4">Calcular Total y Pagar</button>
    </form>
</body>
</html>