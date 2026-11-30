<?php

$alert = CrudController::handleAttachments();
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$lessons = CrudController::listTable('lessons?orderBy=id_lesson&orderMode=DESC');
$attachments = CrudController::listTable('relations?rel=attachments,courses&type=attachment,course&orderBy=id_attachment&orderMode=DESC');

$editAtt = null;
if (!empty($_GET['edit'])) {
    foreach ($attachments as $a) {
        if ((int) $a->id_attachment === (int) $_GET['edit']) {
            $editAtt = $a;
            break;
        }
    }
}

$filterCourse = (int) ($_GET['course'] ?? 0);
$visibleAtts = $filterCourse > 0
    ? array_values(array_filter($attachments, static fn ($a) => (int) ($a->id_course_attachment ?? 0) === $filterCourse))
    : $attachments;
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
                <i class="fas <?php echo $editAtt ? 'fa-edit' : 'fa-paperclip'; ?> mr-2"></i>
                <?php echo $editAtt ? 'Editar Adjunto / Recurso' : 'Nuevo Adjunto / Material'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/attachments" enctype="multipart/form-data">
                    <input type="hidden" name="crud_action" value="<?php echo $editAtt ? 'update_attachment' : 'create_attachment'; ?>">
                    <?php if ($editAtt): ?>
                        <input type="hidden" name="id_attachment" value="<?php echo (int) $editAtt->id_attachment; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold small">Curso *</label>
                        <select name="id_course_attachment" class="form-control form-control-sm" required>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo (int) $c->id_course; ?>"
                                    <?php echo (int) ($editAtt->id_course_attachment ?? $filterCourse) === (int) $c->id_course ? 'selected' : ''; ?>>
                                    <?php echo CmsTemplateController::h($c->title_course); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Lección asociada (opcional)</label>
                        <select name="id_lesson_attachment" class="form-control form-control-sm">
                            <option value="0">— Recurso general del curso —</option>
                            <?php foreach ($lessons as $les): ?>
                                <option value="<?php echo (int) $les->id_lesson; ?>"
                                    <?php echo (int) ($editAtt->id_lesson_attachment ?? 0) === (int) $les->id_lesson ? 'selected' : ''; ?>>
                                    <?php echo CmsTemplateController::h($les->title_lesson); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Título del recurso *</label>
                        <input type="text" name="title_attachment" class="form-control form-control-sm" required
                               value="<?php echo CmsTemplateController::h($editAtt->title_attachment ?? ''); ?>"
                               placeholder="Ej. Manual Norma E.030 (PDF)">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label class="font-weight-bold small">Tipo de recurso</label>
                            <select name="type_attachment" class="form-control form-control-sm">
                                <?php foreach (['PDF', 'Diapositivas', 'Plantilla Excel', 'Código/ZIP', 'Documento Word', 'Plano DWG', 'Enlace'] as $tp): ?>
                                    <option value="<?php echo $tp; ?>" <?php echo ($editAtt->type_attachment ?? 'PDF') === $tp ? 'selected' : ''; ?>>
                                        <?php echo $tp; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label class="font-weight-bold small">Tamaño</label>
                            <input type="text" name="file_size_attachment" class="form-control form-control-sm"
                                   value="<?php echo CmsTemplateController::h($editAtt->file_size_attachment ?? ''); ?>"
                                   placeholder="Ej. 1.5 MB">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Subir archivo (PDF, ZIP, Office, DWG)</label>
                        <input type="file" name="attachment_file" class="form-control-file small">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">O ingresar URL del archivo *</label>
                        <input type="text" name="file_url_attachment" class="form-control form-control-sm"
                               value="<?php echo CmsTemplateController::h($editAtt->file_url_attachment ?? ''); ?>"
                               placeholder="https://... o /uploads/attachments/...">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Estado</label>
                        <select name="status_attachment" class="form-control form-control-sm">
                            <option value="1" <?php echo ((int) ($editAtt->status_attachment ?? 1)) === 1 ? 'selected' : ''; ?>>Visible</option>
                            <option value="0" <?php echo isset($editAtt) && (int) $editAtt->status_attachment === 0 ? 'selected' : ''; ?>>Oculto</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editAtt ? 'Guardar cambios' : 'Registrar adjunto'; ?>
                    </button>
                    <?php if ($editAtt): ?>
                        <a href="/attachments" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-paperclip mr-2"></i>Materiales y Adjuntos (<?php echo count($visibleAtts); ?>)</span>
                <form method="get" action="/attachments" class="form-inline mt-2 mt-md-0">
                    <select name="course" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="0">Todos los cursos</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?php echo (int) $c->id_course; ?>" <?php echo $filterCourse === (int) $c->id_course ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h($c->title_course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Recurso</th>
                            <th>Curso</th>
                            <th>Tipo / Tamaño</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleAtts as $att): ?>
                            <tr>
                                <td>
                                    <strong><?php echo CmsTemplateController::h($att->title_attachment); ?></strong>
                                    <div class="small text-muted text-truncate" style="max-width:260px;">
                                        <code><?php echo CmsTemplateController::h($att->file_url_attachment); ?></code>
                                    </div>
                                </td>
                                <td class="small"><?php echo CmsTemplateController::h($att->title_course ?? ''); ?></td>
                                <td>
                                    <span class="badge badge-cip"><?php echo CmsTemplateController::h($att->type_attachment); ?></span>
                                    <?php if (!empty($att->file_size_attachment)): ?>
                                        <div class="small text-muted mt-1"><?php echo CmsTemplateController::h($att->file_size_attachment); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/attachments?edit=<?php echo (int) $att->id_attachment; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/attachments" class="d-inline" onsubmit="return confirmDelete('¿Eliminar este adjunto?');">
                                        <input type="hidden" name="crud_action" value="delete_attachment">
                                        <input type="hidden" name="id_attachment" value="<?php echo (int) $att->id_attachment; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visibleAtts)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay adjuntos registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
