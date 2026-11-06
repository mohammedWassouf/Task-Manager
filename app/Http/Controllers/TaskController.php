<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Models\Task;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\CommonMark\Extension\TaskList\TaskListExtension;

class TaskController extends Controller
{
    function addToFavourites($task_id)
    {

        $user_favourite_tasks = Auth::user()->favouriteTasks();
        $user_favourite_tasks->syncWithoutDetaching($task_id);
        $updated_favourites = Auth::user()->favouriteTasks()->get();

        return response()->json(["message" => "task added to favourites succefully", "favourites" => $updated_favourites], 201);
    }

    function getFavourites()
    {

        $updated_favourites = Auth::user()->favouriteTasks()->get();
        return response()->json($updated_favourites, 200);
    }


    function deleteFromFavourites($Task_id)
    {

        $user_favourite_tasks = Auth::user()->favouriteTasks();
        $task = Task::findOrFail($Task_id);
        $user_favourite_tasks->detach($task);

        return response()->json(["message" => "task deleted from favourites succefully"], 201);
    }



    function getTasksByPriority($order)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($order === "down")
            $user_tasks = $user->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
        else if ($order === "up")
            $user_tasks = $user->tasks()->orderByRaw("FIELD(priority,'low','medium','high')")->get();
        else
            return  response()->json(["message" => "please enter up or down"], 400);
        return  response()->json($user_tasks, 200);
    }


    public function getAllTasks()
    {
        // $user = Auth::user();
        // $user_role = $user->role;
        // if ($user_role != "admin")
        //     return response()->json(["message" => "sorry you're not admin"], 401);

        $tasks = Task::all();
        return  response()->json($tasks, 200);
    }


    public function index()
    {
        $user = Auth::user();
        $user_tasks = $user->tasks;
        return  response()->json($user_tasks, 200);
    }


    public function store(StoreTaskRequest $request)
    {

        $user_id = Auth::user()->id;
        $validated_data = $request->validated();
        $validated_data['user_id'] = $user_id;

        $data = Task::create($validated_data);
        return  response()->json($data, 201);
    }

    public function update(UpdateStoreRequest $request, $id)
    {
        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        $tasks_id = $task->user_id;
        if ($user_id != $tasks_id)
            return response()->json(["sorry you can't update"], 200);
        //$task = Task::findorfail($id);
        $task->update($request->validated());
        return response()->json($task, 204);
    }

    public function show($id)
    {
        $task = Task::findorfail($id);
        return response()->json($task, 200);
    }
    public function destroy($id)
    {
        try {
            $task = Task::findorfail($id);
            $task->delete();
            return response()->json(["message" => "task deleted succefully"], 200);
        } catch (ModelNotFoundException $m) {
            return response()->json(["error" => "task not found", "details" => $m->getMessage()], 404);
        } catch (Exception $e) {
            return response()->json(["error" => "something went wrong while deleting", "details" => $e->getMessage()], 404);
        }
    }

    function getTaskUser($id)
    {
        $task = Task::findOrFail($id);
        $data = $task->user;
        return  response()->json($data, 200);
    }

    function addCategoriesToTask($taskId, Request $request)
    {
        $task = Task::findOrFail($taskId);
        $categories = $task->categories()->attach($request->category_id);
        return response()->json(["message " => "categories added succefully to the task !", "categories" => $categories], 201);
    }

    function getTaskCategories($taskId)
    {
        $task = Task::findOrFail($taskId);
        $categories = $task->categories;
        return response()->json($categories, 200);
    }
}
