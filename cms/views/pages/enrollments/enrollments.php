<?php

$alert = CrudController::handleEnrollments();
$users = CrudController::listTable('users?select=id_user,name_user,lastname_user,email_user&orderBy=id_user&orderMode=DESC');
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$enrollments = CrudController::listTable('relations?rel=enrollments,courses,users&type=enrollment,course,user&orderBy=id_enrollment&orderMode=DESC');
?>

<?php if ($alert): ?>
    <div class="alert alert-<?php echo CmsTemplateController::h($alert['type']); ?> alert-dismissible fade show">
        <?php echo CmsTemplateController::h($alert['text']); ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="card card-cip mb-4">
    <div class="card-header">
        <i class="fas fa-user-plus mr-2"></i>Matricular Estudiante Manualmente
    </div>
    <div class="card-body">
        <form method="post" action="/enrollments" class="form-row align-items-end">
            <input type="hidden" name="crud_action" value="create_enrollment">
            <div class="form-group col-md-4 mb-2">
                <label class="font-weight-bold small">Usuario *</label>
                <select name="id_user_enrollment" class="form-control form-control-sm" required>
                    <?php foreach ($users as $u): ?>
                        <option value="<?php echo (int) $u->id_user; ?>">
                            <?php echo CmsTemplateController::h(trim(($u->name_user ?? '') . ' ' . ($u->lastname_user ?? '')) . ' (' . $u->email_user . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-md-4 mb-2">
                <label class="font-weight-bold small">Curso *</label>
                <select name="id_course_enrollment" class="form-control form-control-sm" required>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?php echo (int) $c->id_course; ?>">
                            <?php echo CmsTemplateController::h($c->title_course); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-md-2 mb-2">
                <label class="font-weight-bold small">Monto (S/)</label>
                <input type="number" step="0.01" min="0" name="price_paid_enrollment" class="form-control form-control-sm" value="0.00">
            </div>
            <div class="form-group col-md-2 mb-2">
                <button type="submit" class="btn btn-cip btn-sm btn-block">
                    <i class="fas fa-plus mr-1"></i>Matricular
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card card-cip">
    <div class="card-header">
        <i class="fas fa-clipboard-check mr-2"></i>Matrículas Registradas (<?php echo count($enrollments); ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Monto</th>
                    <th>Progreso / Estado</th>
                    <th class="text-right">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enrollments as $enr): ?>
                    <tr>
                        <td><?php echo (int) $enr->id_enrollment; ?></td>
                        <td>
                            <strong><?php echo CmsTemplateController::h(trim(($enr->name_user ?? '') . ' ' . ($enr->lastname_user ?? ''))); ?></strong>
                            <div class="small text-muted"><?php echo CmsTemplateController::h($enr->email_user ?? ''); ?></div>
                        </td>
                        <td class="small"><?php echo CmsTemplateController::h($enr->title_course ?? ''); ?></td>
                        <td>S/ <?php echo number_format((float) ($enr->price_paid_enrollment ?? 0), 2); ?></td>
                        <td>
                            <form method="post" action="/enrollments" class="form-inline">
                                <input type="hidden" name="crud_action" value="update_enrollment">
                                <input type="hidden" name="id_enrollment" value="<?php echo (int) $enr->id_enrollment; ?>">
                                <input type="number" min="0" max="100" name="progress_enrollment" class="form-control form-control-sm mr-1" style="width:70px;"
                                       value="<?php echo (int) ($enr->progress_enrollment ?? 0); ?>">
                                <select name="status_enrollment" class="form-control form-control-sm mr-1">
                                    <?php foreach (['Activo', 'Finalizado', 'Cancelado'] as $st): ?>
                                        <option value="<?php echo $st; ?>" <?php echo ($enr->status_enrollment ?? 'Activo') === $st ? 'selected' : ''; ?>>
                                            <?php echo $st; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-cip" title="Actualizar">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-right">
                            <form method="post" action="/enrollments" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta matrícula?');">
                                <input type="hidden" name="crud_action" value="delete_enrollment">
                                <input type="hidden" name="id_enrollment" value="<?php echo (int) $enr->id_enrollment; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($enrollments)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No existen matrículas registradas todavía.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
