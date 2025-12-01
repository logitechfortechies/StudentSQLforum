<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0 rounded-lg mt-4">
            <div class="card-header">
                <h3 class="text-center font-weight-light my-3">Ask a Question</h3>
            </div>
            
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="posttext" class="form-label fw-bold">Your Question</label>
                        <textarea class="form-control" id="posttext" name="posttext" rows="5" placeholder="Type your question here..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="moduleid" class="form-label fw-bold">Select Module</label>
                        <select name="moduleid" id="moduleid" class="form-select" required>
                            <option value="">-- Choose a Module --</option>
                            <?php foreach ($modules as $module): ?>
                                <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8')?>">
                                    <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold">Upload Screenshot (Optional)</label>
                        <input class="form-control" type="file" id="image" name="image">
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Post Question</button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>