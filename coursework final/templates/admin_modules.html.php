<h2>Manage Modules</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">Add New Module</div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Module Name</label>
                        <input type="text" name="module_name" class="form-control" placeholder="e.g. Web Programming" required>
                    </div>
                    <button type="submit" name="add_module" class="btn btn-success w-100">Add Module</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Module Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $module): ?>
                        <tr>
                            <td><?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?></td>
                            <td>
                                <form action="" method="post" onsubmit="return confirm('Delete this module?');">
                                    <input type="hidden" name="id" value="<?=$module['id']?>">
                                    <button type="submit" name="delete_module" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>