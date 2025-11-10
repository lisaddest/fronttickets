<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Editar Ticket
                    </h4>
                    <small>ID: <?php echo $ticket['id']; ?></small>
                </div>
                <div class="card-body">
                    <form method="POST" action="/admin/tickets/<?php echo $ticket['id']; ?>/update">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                       value="<?php echo htmlspecialchars($ticket['nombre']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($ticket['email']); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" 
                                       value="<?php echo htmlspecialchars($ticket['telefono'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="comandancia" class="form-label">Comandancia *</label>
                                <select class="form-select" id="comandancia" name="comandancia" required>
                                    <option value="">Selecciona tu comandancia</option>
                                    <?php foreach ($comandancias as $comandancia): ?>
                                    <option value="<?php echo $comandancia; ?>" <?php echo $ticket['comandancia'] === $comandancia ? 'selected' : ''; ?>>
                                        <?php echo $comandancia; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="departamento" class="form-label">Departamento *</label>
                                <select class="form-select" id="departamento" name="departamento" required>
                                    <option value="">Selecciona el departamento</option>
                                    <?php foreach ($departments as $key => $dept): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $ticket['departamento'] === $key ? 'selected' : ''; ?>>
                                        <?php echo $dept['name']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="prioridad" class="form-label">Prioridad</label>
                                <select class="form-select" id="prioridad" name="prioridad">
                                    <option value="baja" <?php echo $ticket['prioridad'] === 'baja' ? 'selected' : ''; ?>>Baja</option>
                                    <option value="media" <?php echo $ticket['prioridad'] === 'media' ? 'selected' : ''; ?>>Media</option>
                                    <option value="alta" <?php echo $ticket['prioridad'] === 'alta' ? 'selected' : ''; ?>>Alta</option>
                                    <option value="urgente" <?php echo $ticket['prioridad'] === 'urgente' ? 'selected' : ''; ?>>Urgente</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-select" id="estado" name="estado">
                                    <option value="sin_evaluar" <?php echo $ticket['estado'] === 'sin_evaluar' ? 'selected' : ''; ?>>Sin evaluar</option>
                                    <option value="pendiente" <?php echo $ticket['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                    <option value="atendido" <?php echo $ticket['estado'] === 'atendido' ? 'selected' : ''; ?>>Atendido</option>
                                    <option value="cancelado" <?php echo $ticket['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto *</label>
                            <input type="text" class="form-control" id="asunto" name="asunto" 
                                   value="<?php echo htmlspecialchars($ticket['asunto']); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="descripcion" class="form-label">Descripción Detallada *</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="6" required><?php echo htmlspecialchars($ticket['descripcion']); ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Guardar Cambios
                            </button>
                            <a href="/admin/tickets/<?php echo $ticket['id']; ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <a href="/admin/solicitudes" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Volver a la Lista
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
