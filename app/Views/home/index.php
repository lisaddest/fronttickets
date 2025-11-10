<?php if ($showSuccess): ?>
<!-- Mensaje de éxito -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="fas fa-ticket-alt me-2"></i>
            Sistema de Tickets
        </a>
        <div>
            <?php if (isset($isLoggedIn) && $isLoggedIn): ?>
                <a href="/admin/estadisticas" class="btn btn-success btn-sm me-2">
                    <i class="fas fa-tachometer-alt me-1"></i> Panel Admin
                </a>
                <a href="/logout" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión
                </a>
            <?php else: ?>
                <a href="/login" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card success-animation">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h2 class="text-success mt-3">¡Ticket Creado!</h2>
                    <p class="text-muted mb-4">Tu ticket ha sido registrado exitosamente</p>
                    <span class="badge bg-primary fs-5 px-4 py-2">#<?php echo $ticketNumber; ?></span>
                    <p class="text-muted mt-4 small">Tu solicitud será procesada pronto</p>
                    <button onclick="location.href='/'" class="btn btn-primary mt-3">
                        Crear Otro Ticket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
setTimeout(function() {
    location.href = '/';
}, 5000);
</script>

<?php else: ?>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="fas fa-ticket-alt me-2"></i>
            Sistema de Tickets
        </a>
        <div>
            <?php if (isset($isLoggedIn) && $isLoggedIn): ?>
                <a href="/admin/estadisticas" class="btn btn-success btn-sm me-2">
                    <i class="fas fa-tachometer-alt me-1"></i> Panel Admin
                </a>
                <a href="/logout" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión
                </a>
            <?php else: ?>
                <a href="/login" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-5">
    <!-- Departamentos -->
    <div class="row mb-5">
        <?php foreach ($departments as $key => $dept): ?>
        <div class="col-md-4 mb-4">
            <div class="card dept-card h-100" onclick="selectDepartment('<?php echo $key; ?>')">
                <div class="card-body text-center">
                    <div class="dept-icon bg-<?php echo $dept['color']; ?>">
                        <i class="<?php echo $dept['icon']; ?>"></i>
                    </div>
                    <h5 class="card-title"><?php echo $dept['name']; ?></h5>
                    <p class="card-text text-muted"><?php echo $dept['desc']; ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Formulario -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>
                        Crear Nuevo Ticket
                    </h4>
                    <small>Completa el formulario para reportar tu problema o solicitud</small>
                </div>
                <div class="card-body">
                    <form method="POST" action="/">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="comandancia" class="form-label">Comandancia *</label>
                                <select class="form-select" id="comandancia" name="comandancia" required>
                                    <option value="">Selecciona tu comandancia</option>
                                    <?php foreach ($comandancias as $comandancia): ?>
                                    <option value="<?php echo $comandancia; ?>"><?php echo $comandancia; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="departamento" class="form-label">Departamento *</label>
                                <select class="form-select" id="departamento" name="departamento" required>
                                    <option value="">Selecciona el departamento</option>
                                    <?php foreach ($departments as $key => $dept): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $dept['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prioridad" class="form-label">Prioridad</label>
                                <select class="form-select" id="prioridad" name="prioridad">
                                    <option value="baja">Baja</option>
                                    <option value="media" selected>Media</option>
                                    <option value="alta">Alta</option>
                                    <option value="urgente">Urgente</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto *</label>
                            <input type="text" class="form-control" id="asunto" name="asunto" 
                                   placeholder="Describe brevemente el problema" required>
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label">Descripción Detallada *</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="5" 
                                      placeholder="Proporciona todos los detalles posibles sobre el problema..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane me-2"></i>
                            Crear Ticket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectDepartment(dept) {
    document.getElementById('departamento').value = dept;
    document.getElementById('departamento').focus();
}
</script>

<?php endif; ?>
