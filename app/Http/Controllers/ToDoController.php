<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    public function index(Request $request) {
        $todos = $request->user()->todos()->get();
        return view("todos.index", compact("todos"));
    }

    public function show(ToDo $todo) {
        $this->authorizeOwner($todo);

        return view("todos.show", compact("todo"));
    }

    public function create() {
        return view("todos.create");
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "content" => ["required", "max:255"]
        ]);
        $request->user()->todos()->create([
            "content" => $validated["content"],
            "completed" => false,
            "priority" => "medium"
        ]);
        return redirect("/todos");
    }

    public function edit(ToDo $todo){
        $this->authorizeOwner($todo);

        return view("todos.edit", compact("todo"));
    }

    public function update(Request $request, ToDo $todo){
        $this->authorizeOwner($todo);

        $validated = $request->validate([

            "content" => ["required", "max:255"],
            "completed" => ["required", "boolean"]

        ]);

            $todo->content = $validated["content"];
            $todo->completed = $validated["completed"];
            $todo->save();

            return redirect("/todos");
    }

    public function destroy(ToDo $todo)
    {
        $this->authorizeOwner($todo);

        $todo->delete();
        return redirect("/todos");
    }

    private function authorizeOwner(ToDo $todo): void
    {
        abort_unless($todo->user_id === auth()->id(), 404);
    }
}
