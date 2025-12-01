<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-0">My Dashboard</h2>
            <p class="text-muted">Manage the questions you have posted.</p>
        </div>
        <a href="addpost.php" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="fas fa-plus-circle"></i> Create New Post
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-body p-0">
        <?php if (empty($posts)): ?>
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No posts found</h4>
                <p>You haven't posted any questions yet.</p>
                <a href="addpost.php" class="btn btn-primary mt-2">Get Started</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" style="width: 15%;">Date</th>
                            <th style="width: 15%;">Module</th>
                            <th style="width: 40%;">Question Preview</th>
                            <th style="width: 10%;">Image</th>
                            <th class="text-end pe-4" style="width: 20%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td class="ps-4 text-muted">
                                <?=date('d M Y', strtotime($post['postdate']))?>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark bg-opacity-10 border border-info px-2 py-1">
                                    <?=htmlspecialchars($post['moduleName'], ENT_QUOTES, 'UTF-8')?>
                                </span>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 300px;">
                                    <?=htmlspecialchars($post['posttext'], ENT_QUOTES, 'UTF-8')?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($post['image'])): ?>
                                    <i class="fas fa-image text-primary" title="Has Image"></i> Yes
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="editpost.php?id=<?=$post['id']?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    
                                    <form action="deletepost.php" method="post" onsubmit="return confirm('Are you sure you want to delete this post?');" style="display:inline;">
                                        <input type="hidden" name="id" value="<?=$post['id']?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>