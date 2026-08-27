<!DOCTYPE html>
<html>
<head>
    <title>To-Do App</title>
</head>

<body>

<h1>My To-Do List</h1>

<!-- Add Task Form -->
<form method="POST" action="/tasks">
    @csrf

    <input type="text" name="title" placeholder="Enter task">

    <button type="submit">
        Add
    </button>
</form>

<hr>

<!-- Task List -->
<ul>

    @foreach($tasks as $task)

        <li>

            @if($task->is_completed)

                <del>
                    {{ $task->title }}
                </del>

            @else

                {{ $task->title }}

            @endif


            <!-- Complete Button -->
            @if(!$task->is_completed)

                <form method="POST" action="/tasks/{{ $task->id }}/complete" style="display:inline;">

                    @csrf
                    @method('PATCH')

                    <button type="submit">
                        Done
                    </button>

                </form>

            @endif



            <!-- Delete Button -->
            <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Delete
                </button>

            </form>


        </li>

    @endforeach

</ul>


</body>
</html>