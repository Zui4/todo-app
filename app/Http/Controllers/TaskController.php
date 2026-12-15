<?php
declare(strict_types=1);

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class TaskController extends Controller

{
    private array $rules = [
        'name' => 'required|max:100',
    ];

    private array $messages = [
        'name.required' => 'タスク名を入力してください。',
        'name.max'      => 'タスク名は100文字以内で入力してください。',
    ];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index(): View
    {
        $tasks = Task::where('status', false)
            ->orderBy('created_at', 'desc')
            ->get();

        $doneTasks = Task::where('status', true)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('tasks.index', compact('tasks', 'doneTasks'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'due_date' => 'required|date',
    ]);

    Task::create([
        'name' => $validated['name'],
        'due_date' => $validated['due_date'],
        'status' => false,
    ]);

    return redirect()
        ->route('tasks.index')
        ->with('message', 'タスクを追加しました。');
}
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
       public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 

    /**
     * PUT /tasks/{task}  編集内容の保存
     */
   public function update(Request $request, Task $task): RedirectResponse
{
    $validated = $request->validate([
        'name' => 'required|max:100',
        'due_date' => 'required|date',
    ], $this->messages);

    $task->name = $validated['name'];
    $task->due_date = $validated['due_date'];
    $task->save();

    return redirect()
        ->route('tasks.index')
        ->with('message', 'タスクを更新しました。');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを削除しました。');
    }
 public function complete(Task $task): RedirectResponse
    {
        $task->status = true;
        $task->save();

        return redirect()
            ->route('tasks.index')
            ->with('message', 'タスクを完了にしました。');
    }


 
    public function undo ($id)
    {
        $task = Task::findOrFail($id);
        $task->status = false;
        $task->save();
        return redirect()
        ->route('tasks.index')
        ->with('message', '未完了に戻す。');
         
    }
}

