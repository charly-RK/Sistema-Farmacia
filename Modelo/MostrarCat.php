<?php
/**
 * Catalog Products Display & Cart Handler
 */
require_once __DIR__ . '/../Config/Conexion.php';

$sql = "SELECT id_producto, nombre_producto, imagen, descripcion, precio, stock_disponible, categoria FROM productos ORDER BY categoria, nombre_producto ASC";
$resultado = mysqli_query($conn, $sql);

$prevCategoria = null;
?>

<div id="carrito-container">
    <div id="carrito-icon" onclick="toggleCarrito()">🛒</div>
    <h3>Carrito de compras</h3>
    <div id="carrito-content">
        <!-- Shopping cart items populated by JavaScript -->
    </div>
    <button id="btn-comprar" type="button" onclick="enviarCarrito()" style="display: none;">Comprar</button>
</div>

<?php
if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($producto = mysqli_fetch_assoc($resultado)) {
        $stock_disponible = (int)$producto['stock_disponible'];
        $categoria_actual = htmlspecialchars($producto['categoria']);
        $nombreProducto   = htmlspecialchars($producto['nombre_producto']);
        $precioProducto   = (float)$producto['precio'];
        $imagenProducto   = $producto['imagen'];

        if ($categoria_actual !== $prevCategoria) {
            $prevCategoria = $categoria_actual;
?>
            <div class="category-container">
                <h2 class="title"><?php echo $categoria_actual; ?></h2>
                <hr>
            </div>
        <?php
        }
        ?>
        <div class="product-container">
            <div class="container">
                <?php
                $imgSrc = "../img/logo.png";
                if (!empty($imagenProducto) && file_exists(__DIR__ . '/../imagen/' . $imagenProducto)) {
                    $imgSrc = "../imagen/" . htmlspecialchars($imagenProducto);
                }
                ?>
                <img class="product-image" src="<?php echo $imgSrc; ?>" alt="<?php echo $nombreProducto; ?>">
                <div class="product-details">
                    <div class="product-name"><?php echo $nombreProducto; ?></div>
                    <div class="product-price">$<?php echo number_format($precioProducto, 2); ?></div>
                    <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                    <div class="quantity-selector">
                        <label class="quantity-label">Cantidad:</label>
                        <input class="quantity-input" type="number" min="1" max="<?php echo max(1, $stock_disponible); ?>" value="1" <?php echo $stock_disponible <= 0 ? 'disabled' : ''; ?>>
                        <button class="increment-button" onclick="incrementQuantity(this)" <?php echo $stock_disponible <= 0 ? 'disabled' : ''; ?>>+</button>
                    </div>
                    <button class="add-to-cart-button" onclick="addToCart('<?php echo addslashes($producto['nombre_producto']); ?>', <?php echo $precioProducto; ?>, <?php echo $stock_disponible; ?>)" <?php echo $stock_disponible <= 0 ? 'disabled' : ''; ?>>
                        <?php echo $stock_disponible <= 0 ? 'Agotado' : 'Añadir al carrito'; ?>
                    </button>
                </div>
            </div>
        </div>

        <div id="stock-message" class="stock-message">
            <span class="close-btn" onclick="closeMessage()">&times;</span>
            <p id="stock-message-content"></p>
        </div>

<?php
    }
} else {
    echo '<p style="text-align:center; padding: 20px;">No hay productos disponibles en el catálogo.</p>';
}
?>

</div>

<script>
    let carrito = [];

    function addToCart(producto, precio, stockDisponible) {
        const targetBtn = event.target;
        const container = targetBtn.closest('.product-details');
        const quantityInput = container.querySelector('.quantity-input');
        const cantidad = parseInt(quantityInput.value);

        if (cantidad <= 0 || isNaN(cantidad) || cantidad > stockDisponible) {
            showStockMessage('Por el momento no disponemos de stock suficiente para este producto.');
            return;
        }

        const existingProduct = carrito.find(item => item.producto === producto);

        if (existingProduct) {
            const totalCantidad = existingProduct.cantidad + cantidad;
            if (totalCantidad > stockDisponible) {
                const availableToAdd = stockDisponible - existingProduct.cantidad;
                showStockMessage(`No puedes agregar más unidades de ${producto}. Stock disponible: ${availableToAdd}.`);
                return;
            }
            existingProduct.cantidad += cantidad;
        } else {
            carrito.push({
                id: Date.now(),
                producto: producto,
                precio: precio,
                cantidad: cantidad
            });
        }

        const carritoContent = document.getElementById('carrito-content');
        carritoContent.innerHTML = "";
        let granTotal = 0;
        carrito.forEach(item => {
            const subtotal = item.precio * item.cantidad;
            granTotal += subtotal;
            carritoContent.innerHTML += `<div class="carrito-item" style="padding: 5px 0; border-bottom: 1px solid #ddd;">
                <strong>${item.producto}</strong><br>
                <span>Cantidad: ${item.cantidad} | Total: $${subtotal.toFixed(2)}</span>
            </div>`;
        });

        carritoContent.innerHTML += `<div style="margin-top: 10px; font-weight: bold;">Total: $${granTotal.toFixed(2)}</div>`;
        quantityInput.value = 1;

        const btnComprar = document.getElementById('btn-comprar');
        btnComprar.style.display = carrito.length > 0 ? 'block' : 'none';
    }

    function toggleCarrito() {
        const carritoContent = document.getElementById('carrito-content');
        carritoContent.style.display = (carritoContent.style.display === 'block') ? 'none' : 'block';
    }

    function incrementQuantity(button) {
        const quantityInput = button.previousElementSibling;
        const stockAvailable = parseInt(quantityInput.getAttribute('max')) || 1;
        const currentQuantity = parseInt(quantityInput.value) || 1;

        if (currentQuantity < stockAvailable) {
            quantityInput.value = currentQuantity + 1;
        }
    }

    function enviarCarrito() {
        if (carrito.length === 0) {
            alert('El carrito está vacío.');
            return;
        }
        const form = document.createElement('form');
        form.method = 'post';
        form.action = '../Vista/ProcesoC.php';

        const carritoInput = document.createElement('input');
        carritoInput.type = 'hidden';
        carritoInput.name = 'carrito';
        carritoInput.value = JSON.stringify(carrito);
        form.appendChild(carritoInput);

        document.body.appendChild(form);
        form.submit();
    }

    function showStockMessage(message) {
        const stockMessage = document.getElementById('stock-message');
        const stockMessageContent = document.getElementById('stock-message-content');
        if (stockMessage && stockMessageContent) {
            stockMessageContent.innerHTML = message;
            stockMessage.style.display = 'block';
        } else {
            alert(message);
        }
    }

    function closeMessage() {
        const stockMessage = document.getElementById('stock-message');
        if (stockMessage) {
            stockMessage.style.display = 'none';
        }
    }
</script>
