<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="container">
        <h1>Enter the following detaiks to add a task</h1>
        <br><br>
        <form action="{{ route('tasks.store') }}" method="post">
            @csrf
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
            <br><br>
            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea>
            <br><br>
            <label for="is_completed">Status:</label>
            <select id="is_completed" name="is_completed" required>
                <option value="0">Pending</option>
                <option value="1">Completed</option>
            </select>
            <br><br>
            <button type="submit">Add Task</button>
        </form>
    </div>
</body>

</html>