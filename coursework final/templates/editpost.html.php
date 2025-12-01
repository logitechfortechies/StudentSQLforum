<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0 rounded-lg mt-4">
            <div class="card-header">
                <h3 class="text-center font-weight-light my-3">Edit Post</h3>
            </div>
            
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    
                    <input type="hidden" name="postid" value="<?=$post['id']?>">
                    <input type="hidden" name="currentimage" value="<?=$post['image']?>">
                    <input type="hidden" name="creatorid" value="<?=$post['creatorid']?>">

                    <div class="mb-3">
                        <label for="posttext" class="form-label fw-bold">Your Question</label>
                        <textarea class="form-control" id="posttext" name="posttext" rows="5" required><?=htmlspecialchars($post['posttext'], ENT_QUOTES, 'UTF-8')?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="moduleid" class="form-label fw-bold">Select Module</label>
                        <select name="moduleid" id="moduleid" class="form-select" required>
                            <?php foreach ($modules as $module): ?>
                                <option value="<?=$module['id']?>" 
                                    <?php if ($module['id'] == $post['moduleid']) echo 'selected'; ?>>
                                    <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!empty($post['image'])): ?>
                        <div class="mb-3 text-center">
                            <label class="form-label d-block fw-bold">Current Image</label>
                            <img src="uploads/<?=$post['image']?>" alt="Current Post Image" style="max-height: 150px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold">Change Image (Optional)</label>
                        <input class="form-control" type="file" id="image" name="image">
                        <div class="form-text">Leave blank to keep the current image.</div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Update Post</button>
                        <a href="my_post.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>