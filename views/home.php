<?php
require_once "../config/database.php";
require_once "../repository/TodoRepository.php";
require_once "../services/TodoService.php";

// Set up OOP
$db = (new Database())->connect();
$repo = new TodoRepository($db);
$service = new TodoService($repo);

// Handle Add
if (isset($_POST['add'])) {
    $service->addTodo($_POST['title']);
}

// Handle Update
if (isset($_POST['update'])) {
    $service->editTodo($_POST['id'], $_POST['title']);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $service->deleteTodo($_GET['delete']);
}

$todos = $service->listTodos();
?>
<!DOCTYPE html>
<html>
<head>
    <title>OOP Todo (Exact Format)</title>
</head>
<body>

<h2>Todo List</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Enter todo">
    <button name="add">Add</button>
</form>

<br>

<?php foreach ($todos as $todo): ?>
    <form method="POST" style="margin-bottom:5px;">
        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
        <input type="text" name="title" value="<?= htmlspecialchars($todo['title']) ?>">
        <button name="update">Update</button>
        <a href="?delete=<?= $todo['id'] ?>">Delete</a>
    </form>
<?php endforeach; ?>

</body>
</html>