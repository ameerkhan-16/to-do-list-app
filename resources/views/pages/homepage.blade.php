<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="container">
        <h1>Welcome to your own to do list app!!</h1>
        <div class="home-buttons">

            <a href="{{ route('addtask') }}"><button type="button" name="addtask">Add Task</button></a>
            <br><br>
            <a href="{{ route('tasks.index') }}"><button type="button" name="viewtasks">View Tasks</button></a>
        </div>
    </div>
</body>

</html>