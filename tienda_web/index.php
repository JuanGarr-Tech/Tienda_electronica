<?php
session_start();
include 'config/conexion.php'; // Conexión a BD
include 'includes/header.php'; // Aquí cargamos el CSS, menú y estructura HTML
?>

<h2>Catálogo de Productos</h2>
<div class="productos-grid">
    <?php
    $query = "SELECT * FROM productos";
    $resultado = mysqli_query($conexion, $query);

    while($prod = mysqli_fetch_assoc($resultado)): ?>
        <div class="producto-card" style="border: 1px solid #ccc; padding: 10px; margin: 10px;">
            <h3><?php echo $prod['nombre']; ?></h3>
            <p><?php echo $prod['descripcion']; ?></p>
            <p><strong>Precio:</strong> $<?php echo $prod['precio']; ?></p>
            <p>Stock: <?php echo $prod['stock']; ?></p>
            
            <form action="carrito.php" method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $prod['id_producto']; ?>">
                <input type="number" name="cantidad" value="1" min="1" max="<?php echo $prod['stock']; ?>" required>
                <button type="submit" name="agregar">Añadir al carrito</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>

<?php 
include 'includes/footer.php'; 
?>