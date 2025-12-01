<p><?=$totalPosts?> Post have been submitted to the Post Database.</p>
<?php
foreach($posts as $post): ?>
    <blockquote>
        <?=htmlspecialchars($post['posttext'], ENT_QUOTES,'UTF-8')?>
        <br /><?=htmlspecialchars($post['moduleName'], ENT_QUOTES,'UTF-8')?>
        <br /><img height="100px" width="100px" src="uploads/<?=htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8')?>">
        </form>
    </blockquote>
    <?php endforeach;?>
