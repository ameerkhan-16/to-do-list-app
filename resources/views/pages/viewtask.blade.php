<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Tasks</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="container">
        <h1>All Tasks</h1>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <a href="{{ route('addtask') }}"><button>Create New Task</button></a>

            <form action="{{ route('tasks.index') }}" method="GET">
                <select name="filter" onchange="this.form.submit()"
                    style="padding:8px; border-radius:6px; border:1px solid #cbd5e1;">
                    <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>All Tasks</option>
                    <option value="pending" {{ $filter == 'pending' ? 'selected' : '' }}>Pending Tasks</option>
                    <option value="completed" {{ $filter == 'completed' ? 'selected' : '' }}>Completed Tasks</option>
                </select>
            </form>
        </div>
        @foreach ($tasks as $task)
            <div class="task">
                <h3>{{ $task->title }}</h3>
                <p>{{ $task->description }}</p>

                <div class="task-actions">
                    <a href="{{ route('tasks.edit', $task->id) }}" style="text-decoration: none;"><button>Edit</button></a>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
        @if($tasks->isEmpty())
            <p style="text-align:center; color:#555;">No tasks found for this filter.</p>
        @endif

    </div>
</body>

</html>