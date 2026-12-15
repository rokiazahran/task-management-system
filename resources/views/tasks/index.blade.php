
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Task Manager</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">

    <div class="mb-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>My Tasks</h2>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        Add New Task
    </a>
</div>

<div class="row g-2">

    <div class="col-md-6">
        <form action="{{ route('tasks.index') }}" method="GET">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search tasks..."
                       value="{{ request('search') }}">

                <input type="hidden" name="status" value="{{ request('status') }}">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </div>
        </form>
    </div>

    <div class="col-md-3">
        <form action="{{ route('tasks.index') }}" method="GET">
            <input type="hidden" name="search" value="{{ request('search') }}">

            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </form>
    </div>

</div>

</div>




        <!-- Tasks Table -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Due Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tasks as $task)

                            <tr>
                                <td>{{ $task->id }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->description }}</td>
                                <td>{{ $task->status }}</td>
                                <td>{{ $task->due_date }}</td>
                                
                                <td>
    <a href="{{ route('tasks.edit', $task->id) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('tasks.destroy', $task->id) }}"
          method="POST" style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this task?')">
            Delete
        </button>
    </form>
</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No tasks found
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>

</body>
</html>
