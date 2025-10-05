
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
</head>
<body>
  <h1>Editar Producto</h1>

  <form method="post" action="/productos/actualizar/<?= $producto['id'] ?>">
    <p>
      <label>Nombre:</label><br>
      <input type="text" name="nombre" value="<?= esc($producto['nombre']) ?>">
    </p>
    <p>
      <label>Descripción:</label><br>
      <textarea name="descripcion"><?= esc($producto['descripcion']) ?></textarea>
    </p>
    <p>
      <label>Precio:</label><br>
      <input type="number" step="0.01" name="precio" value="<?= esc($producto['precio']) ?>">
    </p>
    <p>
      <label>Stock:</label><br>
      <input type="number" name="stock" value="<?= esc($producto['stock']) ?>">
    </p>
    <p>
      <button type="submit">Actualizar</button>
    </p>
  </form>
</body>
</html>


