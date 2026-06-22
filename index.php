<?php
// aqui va la logica
// Consultas SQL y demas
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
   
    
</head>
<body class="bg-dark text-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg fase-card text-center" style="width: 22rem;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">🌙 </h5>
        </div>
        <div class="card-body">
            <?php if (??????): ?>
                <img src="<?= htmlspecialchars(???????) ?>" 
                     class="img-fluid luna-img mb-3" 
                     alt="Fase lunar día <?= ??????? ?>">
                <h5 class="card-title">Día <?= ?????? ?> del mes</h5>
                <p class="card-text text-muted"><?= htmlspecialchars(???????) ?></p>
                <p class="card-text descripcion"><?= htmlspecialchars(????????) ?></p>
            <?php else: ?>
                <p class="text-danger">No se encontró información para el día <?= ????????? ?></p>
            <?php endif; ?>
        </div>
        <div class="card-footer text-muted small">
           
        </div>
    </div>
</div>

</body>
</html>