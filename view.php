<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>to do list</h1>
    <form>
        <input type="text" name="task" placeholder="New Task" required>
        <button>Add Task</button>
    </form>
    <form method="get">
        <button name="destroy">Termina Sessione</button>
    </form>
    <ul>
        <?php foreach ($tasks as $index => $task) { ?>
            <li>
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $index) { ?>
                    <form method="get">
                        <input type="text" name="save" value="<?php echo $task->text; ?>" required>
                        <button name="edit" value="<?php echo $index; ?>">Save</button>
                    </form>
                <?php } else { ?>
                    <?php echo $task->text; ?>
                    <form method="get">
                        <button name="delete" value="<?php echo $index; ?>">x</button>
                    </form>
                    <form method="get">
                        <button name="edit" value="<?php echo $index; ?>">edit</button>
                    </form>
                <?php } ?>
            </li>
        <?php } ?>
    </ul>
</body>   
</html>