<h2>Manage All Posts</h2>

<div class="card shadow-sm border-0 mt-3">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Author</th>
                        <th>Module</th>
                        <th>Preview</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?=date('d M Y', strtotime($post['postdate']))?></td>
                        <td><?=htmlspecialchars($post['firstname'] . ' ' . $post['lastname'], ENT_QUOTES, 'UTF-8')?></td>
                        <td><span class="badge bg-info text-dark"><?=htmlspecialchars($post['moduleName'], ENT_QUOTES, 'UTF-8')?></span></td>
                        <td><?=substr(htmlspecialchars($post['posttext'], ENT_QUOTES, 'UTF-8'), 0, 50)?>...</td>
                        <td>
                            <form action="" method="post" onsubmit="return confirm('Delete this post?');">
                                <input type="hidden" name="id" value="<?=$post['id']?>">
                                <button type="submit" name="delete_post" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>