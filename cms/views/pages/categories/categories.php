<?php

$alert = CrudController::handleCategories();
$categories = CrudController::listTable('categories?orderBy=id_category&orderMode=DESC');

$editCategory = null;
if (!empty($_GET['edit'])) {
    foreach ($categories as $cat) {
        if ((int) $cat->id_category === (int) $_GET['edit']) {
            $editCategory = $cat;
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
                <i class="fas <?php echo $editCategory ? 'fa-edit' : 'fa-plus-circle'; ?> mr-2"></i>
                <?php echo $editCategory ? 'Editar Categoría' : 'Nueva Categoría'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/categories">
                    <input type="hidden" name="crud_action" value="<?php echo $editCategory ? 'update_category' : 'create_category'; ?>">
                    <?php if ($editCategory): ?>
                        <input type="hidden" name="id_category" value="<?php echo (int) $editCategory->id_category; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold">Nombre de categoría *</label>
                        <input type="text" name="name_category" class="form-control" required
                               value="<?php echo CmsTemplateController::h($editCategory->name_category ?? ''); ?>"
                               placeholder="Ej. Ingeniería Eléctrica">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Slug URL (opcional)</label>
                        <input type="text" name="url_category" class="form-control"
                               value="<?php echo CmsTemplateController::h($editCategory->url_category ?? ''); ?>"
                               placeholder="Se genera automáticamente">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Ícono FontAwesome</label>
                        <input type="text" name="icon_category" class="form-control"
                               value="<?php echo CmsTemplateController::h($editCategory->icon_category ?? 'fas fa-graduation-cap'); ?>">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Descripción</label>
                        <textarea name="description_category" class="form-control" rows="3"><?php echo CmsTemplateController::h($editCategory->description_category ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Estado</label>
                        <select name="status_category" class="form-control">
                            <option value="1" <?php echo ((int) ($editCategory->status_category ?? 1)) === 1 ? 'selected' : ''; ?>>Activa</option>
                            <option value="0" <?php echo isset($editCategory) && (int) $editCategory->status_category === 0 ? 'selected' : ''; ?>>Inactiva</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editCategory ? 'Guardar cambios' : 'Crear categoría'; ?>
                    </button>
                    <?php if ($editCategory): ?>
                        <a href="/categories" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header">
                <i class="fas fa-tags mr-2"></i>Listado de Categorías (<?php echo count($categories); ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Categoría</th>
                            <th>URL</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?php echo (int) $cat->id_category; ?></td>
                                <td>
                                    <i class="<?php echo CmsTemplateController::h($cat->icon_category); ?> mr-1" style="color:#6C0E10;"></i>
                                    <strong><?php echo CmsTemplateController::h($cat->name_category); ?></strong>
                                </td>
                                <td><code><?php echo CmsTemplateController::h($cat->url_category); ?></code></td>
                                <td>
                                    <span class="badge <?php echo (int) $cat->status_category === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                        <?php echo (int) $cat->status_category === 1 ? 'Activa' : 'Inactiva'; ?>
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/categories?edit=<?php echo (int) $cat->id_category; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/categories" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta categoría?');">
                                        <input type="hidden" name="crud_action" value="delete_category">
                                        <input type="hidden" name="id_category" value="<?php echo (int) $cat->id_category; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($categories)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay categorías registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
