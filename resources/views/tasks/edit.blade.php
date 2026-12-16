
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Task</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: Arial, sans-serif;
        }

        .task-card {
            max-width: 650px;
            margin: 60px auto;
            border: none;
            border-radius: 12px;
        }

        .card-body {
            padding: 35px;
        }

        h3 {
            color: #29243d;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-radius: 7px;
            border: 1px solid #ddd;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #8b75c9;
            box-shadow: 0 0 0 3px rgba(139, 117, 201, 0.12);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .btn-save {
            background-color: #6c4ab6;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 7px;
        }

        .btn-save:hover {
            background-color: #573a99;
            color: white;
        }

        .btn-cancel {
            background-color: #eee;
            color: #444;
            padding: 10px 24px;
            border-radius: 7px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background-color: #ddd;
            color: #333;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card shadow-sm task-card">

            <div class="card-body">

                <h3>Edit Task</h3>
                <p class="subtitle">Update your task details and keep your work organized.</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Task Title</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter task title"
                            value="{{ old('title', $task->title) }}"
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Write task description..."
                        >{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Due Date</label>
                        <input
                            type="date"
                            name="due_date"
                            class="form-control"
                            value="{{ old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}"
                        >
                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-save">
                            Update Task
                        </button>

                        <a href="{{ route('tasks.index') }}" class="btn-cancel">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>

</body>
</html>
