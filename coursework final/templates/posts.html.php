<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Community Questions</h2>
            <a href="addpost.php" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-plus"></i> Ask Question
            </a>
        </div>

        <?php if (empty($posts)): ?>
            <div class="alert alert-info text-center py-4">
                <h4>No questions yet!</h4>
                <p>Be the first one to ask a question in the forum.</p>
            </div>
        <?php else: ?>
            
            <?php foreach ($posts as $post): ?>
            <div class="card shadow-sm border-0 mb-4 post-item">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center fw-bold me-2" style="width: 40px; height: 40px;">
                            <?=strtoupper(substr($post['firstname'], 0, 1))?>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">
                                <?=htmlspecialchars($post['firstname'] . ' ' . $post['lastname'], ENT_QUOTES, 'UTF-8')?>
                            </h6>
                            <small class="text-muted" style="font-size: 0.8rem;">
                                <?=date('d M Y, h:i A', strtotime($post['postdate']))?>
                            </small>
                        </div>
                    </div>
                    <span class="badge bg-light text-primary border align-self-start">
                        <?=htmlspecialchars($post['moduleName'], ENT_QUOTES, 'UTF-8')?>
                    </span>
                </div>

                <div class="card-body">
                    <p class="card-text fs-6 text-dark mt-2 mb-3" style="white-space: pre-line;">
                        <?=htmlspecialchars($post['posttext'], ENT_QUOTES, 'UTF-8')?>
                    </p>

                    <?php if (!empty($post['image'])): ?>
                        <div class="text-center mb-3 bg-light rounded p-2">
                            <img src="uploads/<?=htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8')?>" 
                                 alt="Post Image" 
                                 class="img-fluid rounded" 
                                 style="max-height: 400px; object-fit: contain;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-transparent border-top-0 pb-3 pt-0">
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['creatorid']): ?>
                        <div class="d-flex gap-2">
                            <a href="editpost.php?id=<?=$post['id']?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="deletepost.php" method="post" onsubmit="return confirm('Delete this post?');">
                                <input type="hidden" name="id" value="<?=$post['id']?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>