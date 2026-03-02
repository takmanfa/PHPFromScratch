<h1>
    TASK LIST
</h1>

<div>
    @if (count($tasks))
        @foreach ($tasks as $task)
            <div>{{ $task->title }}</div>
        @endforeach
        <div>we have</div>
    @else
        <div>we dont have</div>
    @endif
</div>