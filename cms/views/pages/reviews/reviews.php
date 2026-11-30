<?php

$alert = CrudController::handleReviews();
$courses = CrudController::listTable('courses?orderBy=title_course&orderMode=ASC');
$users = CrudController::listTable('users?select=id_user,name_user,lastname_user,email_user&orderBy=id_user&orderMode=DESC');
$reviews = CrudController::listTable('relations?rel=reviews,courses,users&type=review,course,user&orderBy=id_review&orderMode=DESC');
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
                <i class="fas fa-star mr-2"></i>Registrar Reseña
            </div>
            <div class="card-body">
                <form method="post" action="/reviews">
                    <input type="hidden" name="crud_action" value="create_review">

                    <div class="form-group">
                        <label class="font-weight-bold small">Curso *</label>
                        <select name="id_course_review" class="form-control form-control-sm" required>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?php echo (int) $c->id_course; ?>">
                                    <?php echo CmsTemplateController::h($c->title_course); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Usuario *</label>
                        <select name="id_user_review" class="form-control form-control-sm" required>
                            <?php foreach ($users as $u): ?>
                                <option value="<?php echo (int) $u->id_user; ?>">
                                    <?php echo CmsTemplateController::h(trim(($u->name_user ?? '') . ' ' . ($u->lastname_user ?? '')) . ' (' . $u->email_user . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Calificación</label>
                            <select name="rating_review" class="form-control form-control-sm">
                                <?php for ($r = 5; $r >= 1; $r--): ?>
                                    <option value="<?php echo $r; ?>"><?php echo $r; ?> estrella(s)</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="font-weight-bold small">Estado</label>
                            <select name="status_review" class="form-control form-control-sm">
                                <option value="1">Aprobada</option>
                                <option value="0">Oculta</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold small">Comentario *</label>
                        <textarea name="comment_review" class="form-control form-control-sm" rows="3" required placeholder="Opinión del estudiante sobre el curso..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i>Guardar reseña
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-comments mr-2"></i>Reseñas y Valoraciones (<?php echo count($reviews); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Estudiante / Curso</th>
                            <th>Comentario</th>
                            <th>Moderación</th>
                            <th class="text-right">Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $rev): ?>
                            <tr>
                                <td class="small">
                                    <strong><?php echo CmsTemplateController::h(trim(($rev->name_user ?? '') . ' ' . ($rev->lastname_user ?? ''))); ?></strong>
                                    <div class="text-muted"><?php echo CmsTemplateController::h($rev->title_course ?? ''); ?></div>
                                </td>
                                <td class="small">
                                    <div class="mb-1" style="color:#6C0E10;">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <i class="<?php echo $s <= (int) $rev->rating_review ? 'fas' : 'far'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <?php echo CmsTemplateController::h($rev->comment_review); ?>
                                </td>
                                <td>
                                    <form method="post" action="/reviews" class="form-inline">
                                        <input type="hidden" name="crud_action" value="update_review">
                                        <input type="hidden" name="id_review" value="<?php echo (int) $rev->id_review; ?>">
                                        <input type="hidden" name="rating_review" value="<?php echo (int) $rev->rating_review; ?>">
                                        <select name="status_review" class="form-control form-control-sm mr-1">
                                            <option value="1" <?php echo (int) ($rev->status_review ?? 1) === 1 ? 'selected' : ''; ?>>Aprobada</option>
                                            <option value="0" <?php echo (int) ($rev->status_review ?? 1) === 0 ? 'selected' : ''; ?>>Oculta</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-cip" title="Actualizar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-right">
                                    <form method="post" action="/reviews" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta reseña?');">
                                        <input type="hidden" name="crud_action" value="delete_review">
                                        <input type="hidden" name="id_review" value="<?php echo (int) $rev->id_review; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($reviews)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay reseñas registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
