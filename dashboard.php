<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php"); exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="container mt-5">
    <h1>Bienvenido, Administrador</h1>
    <a href="index.php" class="btn btn-danger mb-4">Cerrar Sesión</a>

    <div class="card">
        <div class="card-header">Ventas de la Semana (Gráfica Requerida)</div>
        <div class="card-body">
            <canvas id="miGrafica" style="max-height: 400px;"></canvas>
        </div>
    </div>

    <script>
        // Código JS para implementar la gráfica
        const ctx = document.getElementById('miGrafica');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'],
                datasets: [{
                    label: '# de Ventas',
                    data: [12, 19, 3, 5, 2], // Datos ficticios
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            }
        });
    </script>
</body>
</html>