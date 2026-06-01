<?php
// Incluir conexión a la base de datos
include 'include/db.php';

// Consultar todos los productos ordenados por categoría
$query = "SELECT * FROM productos ORDER BY categoria, id";
$resultado = mysqli_query($conexion, $query);

$page_title = "Danilo Tonato | Catálogo";
include 'include/header.php';
?>

    <!-- ===== SECCIÓN CATÁLOGO ===== -->
    <section class="catalogo-section">
        <div class="container">

            <h2 class="section-title">Catálogo</h2>
            <p class="section-sub">Equipos y servicios para la aventura en montaña</p>

            <!-- Filtros por categoría sin recargar la página -->
            <div class="filtros">
                <button class="filtro-btn active" onclick="filtrarCategoria('todos', event)">
                    Todos
                </button>
                <button class="filtro-btn" onclick="filtrarCategoria('Equipos de Camping', event)">
                    Camping
                </button>
                <button class="filtro-btn" onclick="filtrarCategoria('Tecnología de Aventura', event)">
                    Tecnología
                </button>
                <button class="filtro-btn" onclick="filtrarCategoria('Equipamiento Técnico', event)">
                    Técnico
                </button>
                <button class="filtro-btn" onclick="filtrarCategoria('Tours Guiados', event)">
                    Tours
                </button>
            </div>

            <!-- Grid de productos generado dinámicamente desde MySQL -->
            <div class="productos-grid" id="productos-grid">

                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($resultado)): ?>

                        <div class="producto-card glass" data-categoria="<?= htmlspecialchars($p['categoria']) ?>">

                            <!-- Imagen del producto desde URL guardada en BD -->
                            <div class="producto-img">
                                <img src="<?= htmlspecialchars($p['imagen']) ?>"
                                     alt="<?= htmlspecialchars($p['nombre']) ?>"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=600&q=80'">
                                <span class="categoria-badge">
                                    <?= htmlspecialchars($p['categoria']) ?>
                                </span>
                            </div>

                            <!-- Información del producto -->
                            <div class="producto-info">
                                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                                <p><?= htmlspecialchars($p['descripcion']) ?></p>
                                <div class="producto-footer">
                                    <span class="precio">
                                        $<?= number_format($p['precio'], 2) ?>
                                    </span>
                                    <button class="btn-detalle">Ver detalle</button>
                                </div>
                            </div>

                        </div>

                    <?php endwhile; ?>
                    <?php mysqli_free_result($resultado); ?>

                <?php else: ?>
                    <p class="no-productos">No hay productos disponibles.</p>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- Filtro de categorías por JS sin recargar la página -->
    <script>
        function filtrarCategoria(categoria, event) {
            // Activar botón seleccionado
            document.querySelectorAll('.filtro-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Mostrar u ocultar tarjetas según categoría
            document.querySelectorAll('.producto-card').forEach(card => {
                card.style.display = (categoria === 'todos' || card.dataset.categoria === categoria)
                    ? 'block' : 'none';
            });
        }
    </script>

<?php
// Cerrar conexión y cargar footer
mysqli_close($conexion);
include 'include/footer.php';
?>