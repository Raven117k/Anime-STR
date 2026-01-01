<?php
require 'conn.php';

$result = $conn->query("SELECT * FROM todo_tasks ORDER BY created_at DESC");

if ($result && $result->num_rows > 0):
    while ($task = $result->fetch_assoc()):
?>
    <div class="d-flex align-items-center border-bottom py-2">
        <input class="form-check-input m-0 toggle-task" type="checkbox" data-id="<?= $task['id'] ?>" <?= $task['is_done'] ? 'checked' : '' ?>>
        <div class="w-100 ms-3">
            <div class="d-flex w-100 align-items-center justify-content-between">
                <span><?= $task['is_done'] ? "<del>{$task['task']}</del>" : $task['task'] ?></span>
                <button class="btn btn-sm text-primary delete-task" data-id="<?= $task['id'] ?>"><i class="fa fa-times"></i></button>
            </div>
        </div>
    </div>
<?php
    endwhile;
endif;
?>
