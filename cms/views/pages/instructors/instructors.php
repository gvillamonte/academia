<?php

$alert = CrudController::handleInstructors();
$instructors = CrudController::listTable('instructors?orderBy=id_instructor&orderMode=DESC');

$editInst = null;
if (!empty($_GET['edit'])) {
    foreach ($instructors as $inst) {
        if ((int) $inst->id_instructor === (int) $_GET['edit']) {
            $editInst = $inst;
            break;
        }
    }
}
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
                <i class="fas <?php echo $editInst ? 'fa-edit' : 'fa-user-plus'; ?> mr-2"></i>
                <?php echo $editInst ? 'Editar Instructor' : 'Nuevo Instructor'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/instructors">
                    <input type="hidden" name="crud_action" value="<?php echo $editInst ? 'update_instructor' : 'create_instructor'; ?>">
                    <?php if ($editInst): ?>
                        <input type="hidden" name="id_instructor" value="<?php echo (int) $editInst->id_instructor; ?>">
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Nombres *</label>
                            <input type="text" name="name_instructor" class="form-control form-control-sm" required
                                   value="<?php echo CmsTemplateController::h($editInst->name_instructor ?? ''); ?>"
                                   placeholder="Ej. Ing. Carlos">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Apellidos *</label>
                            <input type="text" name="lastname_instructor" class="form-control form-control-sm" required
                                   value="<?php echo CmsTemplateController::h($editInst->lastname_instructor ?? ''); ?>"
                                   placeholder="Ej. Torres CIP">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Correo electrónico *</label>
                        <input type="email" name="email_instructor" class="form-control form-control-sm" required
                               value="<?php echo CmsTemplateController::h($editInst->email_instructor ?? ''); ?>"
                               placeholder="docente@academiacip.com">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Código CIP</label>
                            <input type="text" name="cip_code_instructor" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editInst->cip_code_instructor ?? ''); ?>"
                                   placeholder="Ej. 20260002">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Teléfono</label>
                            <input type="text" name="phone_instructor" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editInst->phone_instructor ?? ''); ?>"
                                   placeholder="984000000">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Especialidad *</label>
                        <input type="text" name="specialty_instructor" class="form-control form-control-sm" required
                               value="<?php echo CmsTemplateController::h($editInst->specialty_instructor ?? ''); ?>"
                               placeholder="Ej. Ingeniería Estructural / BIM">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Foto / Avatar (URL)</label>
                        <input type="text" name="photo_instructor" class="form-control form-control-sm"
                               value="<?php echo CmsTemplateController::h($editInst->photo_instructor ?? '/views/assets/img/instructor1.jpg'); ?>">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Reseña / Biografía</label>
                        <textarea name="bio_instructor" class="form-control form-control-sm" rows="3"><?php echo CmsTemplateController::h($editInst->bio_instructor ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Estado</label>
                        <select name="status_instructor" class="form-control form-control-sm">
                            <option value="1" <?php echo ((int) ($editInst->status_instructor ?? 1)) === 1 ? 'selected' : ''; ?>>Activo</option>
                            <option value="0" <?php echo isset($editInst) && (int) $editInst->status_instructor === 0 ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editInst ? 'Guardar cambios' : 'Registrar instructor'; ?>
                    </button>
                    <?php if ($editInst): ?>
                        <a href="/instructors" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-chalkboard-teacher mr-2"></i>Plana Docente / Instructores (<?php echo count($instructors); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Instructor</th>
                            <th>Especialidad / CIP</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructors as $inst): ?>
                            <tr>
                                <td><?php echo (int) $inst->id_instructor; ?></td>
                                <td>
                                    <strong><?php echo CmsTemplateController::h(trim(($inst->name_instructor ?? '') . ' ' . ($inst->lastname_instructor ?? ''))); ?></strong>
                                    <div class="small text-muted"><?php echo CmsTemplateController::h($inst->email_instructor); ?></div>
                                </td>
                                <td>
                                    <span class="badge badge-cip"><?php echo CmsTemplateController::h($inst->specialty_instructor); ?></span>
                                    <?php if (!empty($inst->cip_code_instructor)): ?>
                                        <div class="small text-muted mt-1">CIP: <?php echo CmsTemplateController::h($inst->cip_code_instructor); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo (int) ($inst->status_instructor ?? 1) === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                        <?php echo (int) ($inst->status_instructor ?? 1) === 1 ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/instructors?edit=<?php echo (int) $inst->id_instructor; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/instructors" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este instructor?');">
                                        <input type="hidden" name="crud_action" value="delete_instructor">
                                        <input type="hidden" name="id_instructor" value="<?php echo (int) $inst->id_instructor; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($instructors)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay instructores registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
