<?php
include("../Config/LoginBD.php");



$sql = "SELECT * FROM productos ORDER BY categoria"; // Ordenar los productos por categoría
$resultado = mysqli_query($conn, $sql);

$prevCategoria = null;

// Función para obtener el stock disponible de un producto específico
function obtenerStockDisponible($producto_id)
{
    global $conn;
    $query = "SELECT stock_disponible FROM productos WHERE id_producto = '$producto_id'";
    $resultado = mysqli_query($conn, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila['stock_disponible'];
    }

    return 0;
}

// Función para actualizar el stock disponible de un producto específico
function actualizarStockDisponible($producto_id, $nuevo_stock)
{
    global $conn;
    $query = "UPDATE productos SET stock_disponible = '$nuevo_stock' WHERE id_producto = '$producto_id'";
    mysqli_query($conn, $query);
}

?>



<div id="carrito-container">
    <div id="carrito-icon" onclick="toggleCarrito()">🛒</div>
    <h3>Carrito de compras</h3>
    <div id="carrito-content">

        <!-- El contenido del carrito se mostrará aquí -->
    </div>
    <button id="btn-comprar" type="button" onclick="enviarCarrito()">Comprar</button>

</div>

<?php

while ($producto = mysqli_fetch_assoc($resultado)) {
    $stock_disponible = $producto['stock_disponible'];
    $categoria_actual = $producto['categoria'];

    if ($categoria_actual !== $prevCategoria) {
        // Mostrar la categoría solo cuando cambia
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
            <img class="product-image" src="../imagen/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre_producto']; ?>">
            <div class="product-details">
                <div class="product-name"><?php echo $producto['nombre_producto']; ?></div>
                <div class="product-price">$<?php echo $producto['precio']; ?></div>
                <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                <div class="quantity-selector">
                    <label class="quantity-label">Cantidad:</label>
                    <input class="quantity-input" type="number" min="1" max="<?php echo $stock_disponible; ?>" value="1">
                    <button class="increment-button" onclick="incrementQuantity(this)">+</button>
                </div>
                <button class="add-to-cart-button" onclick="addToCart('<?php echo $producto['nombre_producto']; ?>', <?php echo $producto['precio']; ?>, <?php echo $stock_disponible; ?>)">Añadir al carrito</button>
            </div>
        </div>
    </div>

    <div id="stock-message" class="stock-message">
        <span class="close-btn" onclick="closeMessage()">&times;</span>
        <p id="stock-message-content"></p>
    </div>

<?php
}


?>

</div>

<script>
    let carrito = [];

    function addToCart(producto, precio, stockDisponible) {
        const quantityInput = event.target.parentNode.querySelector('.quantity-input');
        const cantidad = parseInt(quantityInput.value);
        if (cantidad <= 0 || isNaN(cantidad) || cantidad > stockDisponible) {
            showStockMessage(`Por el momento no disponemos de stock para este producto`);
            return;
        }

        // Verificar si el producto ya está en el carrito
        const existingProduct = carrito.find(item => item.producto === producto);

        if (existingProduct) {
            const totalCantidad = existingProduct.cantidad + cantidad;
            if (totalCantidad > stockDisponible) {
                const availableToAdd = stockDisponible - existingProduct.cantidad;
                showStockMessage(`No puedes agregar más de ${availableToAdd} unidades de ${producto}. Hay ${availableToAdd} unidades en Stock.`);
                return;
            }

            const availableToAdd = stockDisponible - existingProduct.cantidad;
            if (cantidad > availableToAdd) {
                showStockMessage(`No puedes agregar más unidades de ${producto}. Hay ${availableToAdd} unidades en Stock.`);
                return;
            }
            existingProduct.cantidad += cantidad;
        } else {
            // Si el producto no existe, agregarlo al carrito
            const productId = Date.now();
            carrito.push({
                id: productId,
                producto: producto,
                precio: precio,
                cantidad: cantidad
            });
        }

        // Actualizar el contenido del carrito en el lado del cliente
        const carritoContent = document.getElementById('carrito-content');
        carritoContent.innerHTML = "";
        carrito.forEach(item => {
            carritoContent.innerHTML += `<div class="carrito-item">
                <strong>${item.producto}</strong>
                <span>Cantidad: ${item.cantidad}</span>
                <span>Precio: $${(item.precio * item.cantidad).toFixed(2)}</span>
            </div>`;
        });

        quantityInput.value = 1;


        const btnComprar = document.getElementById('btn-comprar');
        btnComprar.style.display = carrito.length > 0 ? 'block' : 'none';


        const addToCartButton = event.target;
        if (stockDisponible - cantidad <= 0) {
            addToCartButton.disabled = true;
        }
    }

    function toggleCarrito() {
        const carritoContent = document.getElementById('carrito-content');
        carritoContent.style.display = carritoContent.style.display === 'block' ? 'none' : 'block';
    }

    function incrementQuantity(button) {
        const quantityInput = button.previousElementSibling;
        const stockAvailable = parseInt(quantityInput.getAttribute('max'));
        const currentQuantity = parseInt(quantityInput.value);

        if (currentQuantity < stockAvailable) {
            quantityInput.value = currentQuantity + 1;
        }
    }

    function enviarCarrito() {

        const form = document.createElement('form');
        form.method = 'post';
        form.action = '../view/ProcesoC.php';


        const carritoInput = document.createElement('input');
        carritoInput.type = 'hidden';
        carritoInput.name = 'carrito';
        carritoInput.value = JSON.stringify(carrito);
        form.appendChild(carritoInput);

        document.body.appendChild(form);
        form.submit();

        if (stockMessages.length > 0) {
            const stockMessageContent = document.getElementById('stock-message-content');
            stockMessageContent.innerHTML = stockMessages.join('<br>');
            const stockMessage = document.getElementById('stock-message');
            stockMessage.style.display = 'block';
        }
    }

    function showStockMessage(message) {
        const stockMessage = document.getElementById('stock-message');
        const stockMessageContent = document.getElementById('stock-message-content');
        stockMessageContent.textContent = message;
        stockMessage.style.display = 'block';
    }

    function closeMessage() {
        const stockMessage = document.getElementById('stock-message');
        stockMessage.style.display = 'none';
    }
</script>


<style>
    #carrito-container {
        position: fixed;
        top: 100px;
        right: 20px;
        width: 250px;
        background-color: #f2f2f2;
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        border-radius: 20px;
    }


    #carrito-icon {
        cursor: pointer;
        font-size: 24px;
        margin-bottom: 5px;
        display: inline-block;
        margin: 0 auto;
    }


    #carrito-content {
        display: none;
        margin-top: 10px;
        text-align: left;
        margin-bottom: 10px;


    }


    .carrito-item {
        padding: 5px;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }


    .carrito-item-added {
        background-color: #d3f2c4;
        border-radius: 10px;
    }

    strong {
        text-transform: uppercase;
    }

    #btn-comprar {
        background-color: #b74add;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: none;
        text-align: center;
        margin: 0 auto;
    }

    /*////////////////////// */
    /*///MENSAJE ALERT STOCK */
    /*///////////////////// */

    .stock-message {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 30px 50px;
        z-index: 9999;
        max-width: 380px;
        text-align: center;
    }

    .stock-message p {
        margin: 0;
        color: #333;
        font-size: 16px;
        line-height: 1.5;
    }

    .close-btn {
        color: #48216c;
        font-size: 26px;
        font-weight: bold;
        cursor: pointer;
        position: absolute;
        top: 8px;
        right: 16px;
    }

    .close-btn:hover {
        color: #683697;
    }


    .stock-message {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>