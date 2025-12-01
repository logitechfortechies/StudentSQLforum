<h2>Manage Users</h2>

<?php if (isset($message)) echo '<div class="alert alert-success">'.$message.'</div>'; ?>
<?php if (isset($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?=htmlspecialchars($user['mem_id'], ENT_QUOTES, 'UTF-8')?></td>
                        <td><?=htmlspecialchars($user['firstname'] . ' ' . $user['lastname'], ENT_QUOTES, 'UTF-8')?></td>
                        <td><?=htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8')?></td>
                        <td>
                            <form action="" method="post" onsubmit="return confirm('Delete this user?');">
                                <input type="hidden" name="id" value="<?=$user['mem_id']?>">
                                <button type="submit" name="delete_user" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>