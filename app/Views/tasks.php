
<?php /** @var array $tasks */ ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TaskFlow - Custom PHP MVC</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f1f5f9; max-width: 550px; margin: 50px auto; padding: 20px; }
        .card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #0f172a; }
        .add-form { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        button { padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-add { background: #2563eb; color: #fff; }
        ul { list-style: none; padding: 0; margin: 0; }
        li { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .done { text-decoration: line-through; color: #94a3b8; }
        .actions { display: flex; gap: 6px; }
        .btn-toggle { background: #10b981; color: #fff; padding: 6px 10px; font-size: 12px; }
        .btn-del { background: #ef4444; color: #fff; padding: 6px 10px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>TaskFlow — Custom PHP MVC</h2>

        <form class="add-form" action="/store" method="POST">
            <input type="text" name="title" placeholder="Add a new task..." required>
            <button type="submit" class="btn-add">Add</button>
        </form>

        <ul>
            <?php foreach ($tasks as $task): ?>
                <li>
                    <span class="<?= $task['status'] ? 'done' : '' ?>">
                        <?= $task['title'] ?>
                    </span>
                    <div class="actions">
                        <form action="/toggle" method="POST">
                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                            <button type="submit" class="btn-toggle"><?= $task['status'] ? 'Undo' : 'Done' ?></button>
                        </form>
                        <form action="/delete" method="POST">
                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                            <button type="submit" class="btn-del">Delete</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>