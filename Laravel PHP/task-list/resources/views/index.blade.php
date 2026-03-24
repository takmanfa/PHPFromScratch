<h1>
    TASK LIST
</h1>

<div>
    {{-- @if (count($tasks)) --}}
        @forelse ($tasks as $task)
            <div>{{ $task->title }}</div>
            <div>{{ $task->description }}</div>
        @empty
            <div>we don't have any tasks</div>
        @endforelse
    {{-- @endif --}}
</div>