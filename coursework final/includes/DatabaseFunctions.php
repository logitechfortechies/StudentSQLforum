<?php
// 1. GENERIC HELPER
function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

// ==========================================================
// 2-5. MODULE FUNCTIONS
// ==========================================================

function getAllModules($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM module');
    $stmt->execute();
    return $stmt->fetchAll();
}

function getModule($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM module WHERE id = :id', $parameters);
    return $query->fetch();
}

function deleteModule($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM module WHERE id = :id', $parameters);
}

function saveModule($pdo, $module) {
    if (empty($module['id'])) {
        $sql = 'INSERT INTO module (moduleName) VALUES (:moduleName)';
        $parameters = [':moduleName' => $module['moduleName']];
    } else {
        $sql = 'UPDATE module SET moduleName = :moduleName WHERE id = :id';
        $parameters = [
            ':moduleName' => $module['moduleName'],
            ':id' => $module['id']
        ];
    }
    query($pdo, $sql, $parameters);
}

// ==========================================================
// 6-10. POST FUNCTIONS
// ==========================================================

function getAllPosts($pdo) {
    $sql = 'SELECT post.id, posttext, postdate, image, moduleName, firstname, lastname, creatorid
            FROM post
            INNER JOIN module ON post.moduleid = module.id
            INNER JOIN member ON post.creatorid = member.mem_id
            ORDER BY postdate DESC';
    $result = query($pdo, $sql);
    return $result->fetchAll();
}

function getPostsByAuthor($pdo, $creatorid) {
    $sql = 'SELECT post.id, posttext, postdate, image, moduleName
            FROM post
            INNER JOIN module ON post.moduleid = module.id
            WHERE creatorid = :creatorid
            ORDER BY postdate DESC';
    $parameters = [':creatorid' => $creatorid];
    $result = query($pdo, $sql, $parameters);
    return $result->fetchAll();
}

function getPost($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM post WHERE id = :id', $parameters);
    return $query->fetch();
}

function deletePost($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM post WHERE id = :id', $parameters);
}

function savePost($pdo, $post) {
    if (empty($post['id'])) {
        $sql = 'INSERT INTO post (posttext, postdate, image, moduleid, creatorid)
                VALUES (:posttext, :postdate, :image, :moduleid, :creatorid)';
        $parameters = [
            ':posttext' => $post['posttext'],
            ':postdate' => date('Y-m-d H:i:s'), 
            ':image' => $post['image'],
            ':moduleid' => $post['moduleid'],
            ':creatorid' => $post['creatorid']
        ];
    } else {
        $sql = 'UPDATE post SET posttext = :posttext, image = :image, moduleid = :moduleid WHERE id = :id';
        $parameters = [
            ':posttext' => $post['posttext'],
            ':image' => $post['image'],
            ':moduleid' => $post['moduleid'],
            ':id' => $post['id']
        ];
    }
    query($pdo, $sql, $parameters);
}

// ==========================================================
// 11-13. USER FUNCTIONS
// ==========================================================

function getAllUsers($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM member');
    $stmt->execute();
    return $stmt->fetchAll();
}

function getUser($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM member WHERE mem_id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

function deleteUser($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM member WHERE mem_id = :id', $parameters);
}
?>