<div>
    Hello I'm blade template
</div>

@isset($name)
    <div> lmao </div>
@endisset

@isset($name)
    <div>The name is {{ $name }}</div>
@endisset
Here are your tasks:
<ul>
    @foreach ($tasks as $task)
        <li>{{ $task }}</li>
    @endforeach
</ul>