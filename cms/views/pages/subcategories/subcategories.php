<?php

$alert = CrudController::handleSubcategories();
$categories = CrudController::listTable('categories?orderBy=name_category&orderMode=ASC');
$subcategories = CrudController::listTable('relations?rel=subcategories,categories&type=subcategory,category&orderBy=id_subcategory&orderMode=DESC');

$editSub = null;
if (!empty($_GET['edit'])) {
    foreach ($subcategories as $s) {
        if ((int) $s->id_subcategory === (int) $_GET['edit']) {
            $editSub = $s;
            break;
        }
    }
}

$filterCat = (int) ($_GET['category'] ?? 0);
$visibleSubs = $filterCat > 0
    ? array_values(array_filter($subcategories, static fn ($s) => (int) ($s->id_category_subcategory ?? 0) === $filterCat))
    : $subcategories;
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
                <i class="fas <?php echo $editSub ? 'fa-edit' : 'fa-plus-circle'; ?> mr-2"></i>
                <?php echo $editSub ? 'Editar Subcategoría' : 'Nueva Subcategoría'; ?>
            </div>
            <div class="card-body">
                <form method="post" action="/subcategories">
                    <input type="hidden" name="crud_action" value="<?php echo $editSub ? 'update_subcategory' : 'create_subcategory'; ?>">
                    <?php if ($editSub): ?>
                        <input type="hidden" name="id_subcategory" value="<?php echo (int) $editSub->id_subcategory; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="font-weight-bold">Categoría padre *</label>
                        <select name="id_category_subcategory" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo (int) $cat->id_category; ?>"
                                    <?php echo (int) ($editSub->id_category_subcategory ?? 0) === (int) $cat->id_category ? 'selected' : ''; ?>>
                                    <?php echo CmsTemplateController::h($cat->name_category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Nombre de subcategoría *</label>
                        <input type="text" name="name_subcategory" class="form-control" required
                               value="<?php echo CmsTemplateController::h($editSub->name_subcategory ?? ''); ?>"
                               placeholder="Ej. Estructuras Metálicas">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Slug URL (opcional)</label>
                        <input type="text" name="url_subcategory" class="form-control"
                               value="<?php echo CmsTemplateController::h($editSub->url_subcategory ?? ''); ?>"
                               placeholder="Se genera automáticamente">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Descripción</label>
                        <textarea name="description_subcategory" class="form-control" rows="3"><?php echo CmsTemplateController::h($editSub->description_subcategory ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Estado</label>
                        <select name="status_subcategory" class="form-control">
                            <option value="1" <?php echo ((int) ($editSub->status_subcategory ?? 1)) === 1 ? 'selected' : ''; ?>>Activa</option>
                            <option value="0" <?php echo isset($editSub) && (int) $editSub->status_subcategory === 0 ? 'selected' : ''; ?>>Inactiva</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cip btn-block">
                        <i class="fas fa-save mr-1"></i> <?php echo $editSub ? 'Guardar cambios' : 'Crear subcategoría'; ?>
                    </button>
                    <?php if ($editSub): ?>
                        <a href="/subcategories" class="btn btn-outline-secondary btn-block btn-sm mt-2">Cancelar edición</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card card-cip">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-sitemap mr-2"></i>Listado de Subcategorías (<?php echo count($visibleSubs); ?>)</span>
                <form method="get" action="/subcategories" class="form-inline mt-2 mt-md-0">
                    <select name="category" class="form-control form-control-sm mr-1" onchange="this.form.submit()">
                        <option value="0">Todas las categorías</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (int) $cat->id_category; ?>" <?php echo $filterCat === (int) $cat->id_category ? 'selected' : ''; ?>>
                                <?php echo CmsTemplateController::h($cat->name_category); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Subcategoría</th>
                            <th>Categoría Padre</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleSubs as $sub): ?>
                            <tr>
                                <td><?php echo (int) $sub->id_subcategory; ?></td>
                                <td>
                                    <strong><?php echo CmsTemplateController::h($sub->name_subcategory); ?></strong>
                                    <div class="small text-muted"><code><?php echo CmsTemplateController::h($sub->url_subcategory); ?></code></div>
                                </td>
                                <td><span class="badge badge-cip"><?php echo CmsTemplateController::h($sub->name_category ?? ''); ?></span></td>
                                <td>
                                    <span class="badge <?php echo (int) ($sub->status_subcategory ?? 1) === 1 ? 'badge-success' : 'badge-secondary'; ?>">
                                        <?php echo (int) ($sub->status_subcategory ?? 1) === 1 ? 'Activa' : 'Inactiva'; ?>
                                    </span>
                                </td>
                                <td class="text-right text-nowrap">
                                    <a href="/subcategories?edit=<?php echo (int) $sub->id_subcategory; ?>" class="btn btn-sm btn-outline-cip mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="post" action="/subcategories" class="d-inline" onsubmit="return confirmDelete('¿Eliminar esta subcategoría?');">
                                        <input type="hidden" name="crud_action" value="delete_subcategory">
                                        <input type="hidden" name="id_subcategory" value="<?php echo (int) $sub->id_subcategory; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($visibleSubs)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay subcategorías registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
