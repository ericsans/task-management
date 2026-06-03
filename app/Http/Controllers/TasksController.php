<?php

namespace App\Http\Controllers;

use App\Http\Filters\TasksFilter;
use App\Http\Requests\ReorderTaskRequest;
use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request The http request instance.
     * @param TasksFilter $filter The filter instance.
     * @return View
     */
    public function index(Request $request, TasksFilter $filter): View
    {
        $projects = Project::all();
        $tasks = $request->query() ? Task::filter($filter)->with(['project'])->get() : collect();

        return view('tasks.index', compact('request', 'projects', 'tasks'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return View
     */
    public function create(): View
    {
        $projects = Project::all();

        return view('tasks.create', ['projects' => $projects]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param TaskRequest $request The FormRequest instance.
     * @return RedirectResponse
     */
    public function store(TaskRequest $request): RedirectResponse
    {
        $nextPriorityValue = Task::where('project_id', $request->input('project_id'))->count();
        Task::create($request->validated() + ['priority' => $nextPriorityValue + 1]);

        return redirect()->route('tasks.index', $request->query())->with('success', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Task $task The selected resouce.
     * @return View
     */
    public function edit(Task $task): RedirectResponse|View
    {
        $projects = Project::all();

        return view('tasks.edit', [
            'projects' => $projects,
            'task' => $task
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param TaskRequest $request Form request instance.
     * @param Task $task The selected resouce.
     * @return RedirectResponse
     */
    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()->route('tasks.index', $request->query())->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Task $task The selected resouce.
     * @return RedirectResponse
     */
    public function delete(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index', request()->query())->with('success', 'Task deleted successfully.');
    }

    /**
     * Reorder task priorities.
     *
     * @param ReorderTaskRequest $request Form request instance.
     * @return JsonResponse
     */
    public function reorder(ReorderTaskRequest $request): JsonResponse
    {
        $values = [];
        $priority = 1;

        foreach ($request->input('ids') as $id) {
            $values[] = [
                'id' => $id,
                'priority' => $priority++
            ];
        }

        Task::upsert($values, ['id'], ['priority']);

        return response()->json();
    }
}
