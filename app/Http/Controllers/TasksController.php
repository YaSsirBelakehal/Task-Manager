<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskResquest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TasksController extends Controller
{ 
  public function addToFavorites($taskId)
  {
    Task::findOrFail($taskId);
    Auth::user()->favoriteTasks()->syncWithoutDetaching($taskId);
    return response()->json( ['message'=>'Task added to favorites'], 200);

  }

  public function removeFromFavorites($taskId)
  {
    Task::findOrFail($taskId);
    Auth::user()->favoriteTasks()->detach($taskId);
    return response()->json( ['message'=>'Task removed from favorites'], 200);
  }
  public function getFavoriteTasks()
  {


  }
   public function addCategoriesToTask(Request $request,$taskId){
 $task=Task::findOrFail($taskId);
 $task->categories()->attach($request->category_id);
 return response()->json( 'category attached successfuly', 200);
}

public function getTaskCategories($taskId){
    $categories=Task::findOrFail($taskId)->categories;
 return response()->json( $categories, 200);
   }


  public function getTasksByPriority() {
        $tasks =Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
      return response()->json($tasks, 200);
    }






    public function getAllTasks(Request $request)
    {
          $tasks =Task::all();
      return response()->json($tasks, 200);
    }

    public function index() {
        $tasks =Auth::user()->tasks;
      return response()->json($tasks, 200);
    }


    public function store(StoreTaskResquest $request)
    { 
        $user = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user;
        $task = Task::create($validatedData);
        return response()->json($task, 201);


   }

    

public function update(UpdateTaskRequest $request, $id)
     {
    $user_id= Auth::user()->id;
    $task = Task::findOrFail($id);
    if ($task->user_id != $user_id)
    return response()->json(['message' => 'Unauthorized'], 403);
    
    $task->update($request->validated());

    return response()->json($task, 200);
}


    public function show($id)
{
    $task = Task::find($id);


    return response()->json($task, 200);

}
public function destroy($id)
{
try { 
   $task = Task::findOrfail($id);
    $task->delete();
    return response()->json('task deleted succuessfully',200);
  }
    catch(ModelNotFoundException $m){ 
 return response()->json([
'error'=>'task not found',
'details'=> $m->getMessage()
  ],404);
}
  catch (Exception $m) { 
  return response()->json([
'error'=>'something went wrong while deleting the task',
'details'=> $m->getMessage()
  ],404);
}
}
}


