<h2><?= $module['id'] ?? null ? 'Edit Module' : 'Add a New Module' ?></h2>

<form action="modules.php" method="POST">
    <input type="hidden" name="moduleid" value="<?= $module['id'] ?? '' ?>">
    
    <label for="moduletext">Module Name:</label>
    <input type="text" id="moduletext" name="moduletext" value="<?= $module['moduleName'] ?? '' ?>" required>
    
    <input type="submit" name="submit" value="Save Module">
</form>

<hr>

<h2>All Modules</h2>

<table>
    <thead>
        <tr>
            <th>Module Name</th>
            <th style="width: 10%">&nbsp;</th>
            <th style="width: 10%">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($allModules as $mod): ?>
        <tr>
            <td><?= htmlspecialchars($mod['moduleName'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="modules.php?edit=<?= $mod['id'] ?>">Edit</a>
            </td>
            <td>
                <form action="deletemodule.php" method="POST">
                    <input type="hidden" name="id" value="<?= $mod['id'] ?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>