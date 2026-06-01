<?php
// Título de la página para el header
$page_title = "Danilo Tonato | Inicio";
include 'include/header.php';
?>

    <!-- =====  Presentacion principal ===== -->
    <section class="hero">
        <div class="hero-content glass">

            <!-- Foto de perfil con fallback a avatar generado -->
            <div class="foto-perfil">
                <img src="img/foto.jpg" 
                     alt="Danilo Tonato"
                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Danilo+Tonato&size=150&background=2d6a4f&color=fff'">
            </div>

            <h1>Danilo Tonato</h1>
            <p class="subtitulo">Estudiante de Ingeniería en TI · 6to Semestre</p>
            <p class="subtitulo">Montañista · Apasionado por la tecnología</p>

            <!-- Botones de navegación rápida -->
            <div class="hero-btns">
                <a href="perfil.php" class="btn-primary">
                    <i class="fas fa-user"></i> Sobre mí
                </a>
                <a href="catalogo.php" class="btn-secondary">
                    <i class="fas fa-store"></i> Ver catálogo
                </a>
            </div>

        </div>
    </section>

<?php include 'include/footer.php'; ?>