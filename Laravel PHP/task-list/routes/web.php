<?php

use Illuminate\Support\Facades\Route;

class Task
{
  public function __construct(
    public int $id,
    public string $title,
    public string $description,
    public ?string $long_description,
    public bool $completed,
    public string $created_at,
    public string $updated_at
  ) {
  }
}

$tasks = [
  new Task(
    1,
    'Buy groceries',
    'Task 1 description',
    'Task 1 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
  ),
  new Task(
    2,
    'Sell old stuff',
    'Task 2 description',
    null,
    false,
    '2023-03-02 12:00:00',
    '2023-03-02 12:00:00'
  ),
  new Task(
    3,
    'Learn programming',
    'Task 3 description',
    'Task 3 long description',
    true,
    '2023-03-03 12:00:00',
    '2023-03-03 12:00:00'
  ),
  new Task(
    4,
    'Take dogs for a walk',
    'Task 4 description',
    null,
    false,
    '2023-03-04 12:00:00',
    '2023-03-04 12:00:00'
  ),
];

Route::get('/', function () {
    return view('index', [
        'name' => 'Takman',
        'tasks' => [
            'Go to the store',
            'Go to the bank',
            'Go to the post office'
        ]
    ]);
});

Route::get('/yes', function() {
    return 'NEINN';
})->name('angry german no');

Route::get('/check/{thingy}', function($thingy) {
    return 'Let\'s check ' . $thingy;
});

Route::get('/ehh', function() {
    return redirect('/yes');
});

Route::get('/angy', function() {
    return redirect()->route('angry german no');
});

Route::fallback(function () {
    return 'nuffingk to see here';
});