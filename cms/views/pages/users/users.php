<?php

$alert = CrudController::handleUsers();
$users = CrudController::listTable('users?select=id_user,rol_user,name_user,lastname_user,email_user,cip_code_user,specialty_user,status_user,date_created_user&orderBy=id_user&orderMode=DESC');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?php echo CmsTemplateController::h($alert['type']); ?> alert-dismissible fade show">
        <?php echo CmsTemplateController::h($alert['text']); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-user-plus mr-2"></i>Registrar Usuario
            </div>
            <div class="card-body">
                <form method="post" action="/users">
                    <input type="hidden" name="crud_action" value="create_user">

                    <div class="form-group">
                        <label class="font-weight-bold">Nombres *</label>
                        <input type="text" name="name_user" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Apellidos *</label>
                        <input type="text" name="lastname_user" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Correo electrónico *</label>
                        <input type="email" name="email_user" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Contraseña *</label>
                        <input type="password" name="password_user" class="form-control" minlength="6" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Código CIP (opcional)</label>
                        <input type="text" name="cip_code_user" class="form-control" placeholder="Ej. 12345678">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Rol</label>
                        <select name="rol_user" class="form-control">
                            <option value="student">Estudiante</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> Guardar usuario
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-users mr-2"></i>Usuarios Registrados (<?php echo count($users); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre y Correo</th>
                            <th>Rol / Estado</th>
                            <th class="text-right">Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo (int) $u->id_user; ?></td>
                                <td>
                                    <strong><?php echo CmsTemplateController::h(trim(($u->name_user ?? '') . ' ' . ($u->lastname_user ?? ''))); ?></strong>
                                    <?php if (!empty($u->cip_code_user)): ?>
                                        <span class="badge badge-info ml-1">CIP <?php echo CmsTemplateController::h($u->cip_code_user); ?></span>
                                    <?php endif; ?>
                                    <div class="small text-muted"><?php echo CmsTemplateController::h($u->email_user); ?></div>
                                </td>
                                <td>
                                    <form method="post" action="/users" class="form-inline">
                                        <input type="hidden" name="crud_action" value="update_user">
                                        <input type="hidden" name="id_user" value="<?php echo (int) $u->id_user; ?>">
                                        <select name="rol_user" class="form-control form-control-sm mr-1">
                                            <option value="student" <?php echo ($u->rol_user ?? 'student') === 'student' ? 'selected' : ''; ?>>Estudiante</option>
                                            <option value="admin" <?php echo ($u->rol_user ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                        <select name="status_user" class="form-control form-control-sm mr-1">
                                            <option value="1" <?php echo ((int) ($u->status_user ?? 1)) === 1 ? 'selected' : ''; ?>>Activo</option>
                                            <option value="0" <?php echo (int) ($u->status_user ?? 1) === 0 ? 'selected' : ''; ?>>Inactivo</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-cip" title="Actualizar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-right">
                                    <form method="post" action="/users" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este usuario?');">
                                        <input type="hidden" name="crud_action" value="delete_user">
                                        <input type="hidden" name="id_user" value="<?php echo (int) $u->id_user; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
