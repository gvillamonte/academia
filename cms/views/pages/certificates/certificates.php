<?php

$alert = CrudController::handleCertificates();
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$users = CrudController::listTable('users?select=id_user,name_user,lastname_user,email_user&orderBy=id_user&orderMode=DESC');
$certificates = CrudController::listTable('relations?rel=certificates,courses,users&type=certificate,course,user&orderBy=id_certificate&orderMode=DESC');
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
                <i class="fas fa-certificate mr-2"></i>Emitir Certificado / Constancia
            </div>
            <div class="card-body">
                <form method="post" action="/certificates">
                    <input type="hidden" name="crud_action" value="create_certificate">

                    <div class="form-group">
                        <label class="font-weight-bold small">Estudiante / Colegiado *</label>
                        <select name="id_user_certificate" class="form-control form-control-sm" required>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo (int) $u->id_user; ?>">
                                    <?php echo CmsTemplateController::h(trim(($u->name_user ?? '') . ' ' . ($u->lastname_user ?? '')) . ' (' . $u->email_user . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Curso culminado *</label>
                        <select name="id_course_certificate" class="form-control form-control-sm" required>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo (int) $c->id_course; ?>">
                                    <?php echo CmsTemplateController::h($c->title_course); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Código único (opcional — se genera automático)</label>
                        <input type="text" name="code_certificate" class="form-control form-control-sm text-uppercase"
                               placeholder="Ej. CIP-CERT-2026-0002">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Fecha de emisión</label>
                            <input type="date" name="issue_date_certificate" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Estado</label>
                            <select name="status_certificate" class="form-control form-control-sm">
                                <option value="Emitido">Emitido</option>
                                <option value="Anulado">Anulado</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-award mr-1"></i>Emitir certificado
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-award mr-2"></i>Certificados Emitidos (<?php echo count($certificates); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Estudiante</th>
                            <th>Curso</th>
                            <th>Estado</th>
                            <th class="text-right">Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($certificates as $cert): ?>
                            <tr>
                                <td>
                                    <strong><code><?php echo CmsTemplateController::h($cert->code_certificate); ?></code></strong>
                                    <div class="small text-muted"><?php echo CmsTemplateController::h($cert->issue_date_certificate); ?></div>
                                </td>
                                <td class="small">
                                    <strong><?php echo CmsTemplateController::h(trim(($cert->name_user ?? '') . ' ' . ($cert->lastname_user ?? ''))); ?></strong>
                                    <div class="text-muted"><?php echo CmsTemplateController::h($cert->email_user ?? ''); ?></div>
                                </td>
                                <td class="small"><?php echo CmsTemplateController::h($cert->title_course ?? ''); ?></td>
                                <td>
                                    <form method="post" action="/certificates" class="form-inline">
                                        <input type="hidden" name="crud_action" value="update_certificate">
                                        <input type="hidden" name="id_certificate" value="<?php echo (int) $cert->id_certificate; ?>">
                                        <select name="status_certificate" class="form-control form-control-sm mr-1">
                                            <option value="Emitido" <?php echo ($cert->status_certificate ?? 'Emitido') === 'Emitido' ? 'selected' : ''; ?>>Emitido</option>
                                            <option value="Anulado" <?php echo ($cert->status_certificate ?? '') === 'Anulado' ? 'selected' : ''; ?>>Anulado</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-cip" title="Actualizar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-right">
                                    <form method="post" action="/certificates" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este certificado?');">
                                        <input type="hidden" name="crud_action" value="delete_certificate">
                                        <input type="hidden" name="id_certificate" value="<?php echo (int) $cert->id_certificate; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($certificates)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay certificados emitidos aún.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
