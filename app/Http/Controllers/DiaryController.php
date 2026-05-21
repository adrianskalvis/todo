<?php

namespace App\Http\Controllers;

use App\Models\Diary;
use Illuminate\Http\Request;

class DiaryController extends Controller
{
    public function index(Request $request) {
        $diaries = $request->user()->diaries()->get();
        return view("diaries.index", compact("diaries"));
    }

    public function show(Diary $diary) {
        $this->authorizeOwner($diary);

        return view("diaries.show", compact("diary"));
    }

    public function create() {
        return view("diaries.create");
    }

    public function store(Request $request) {
        $validated = $request->validate([
            "title" => ["required", "max:100"],
            "content" => ["required", "max:255"],
            "date" => ["required", "date"]
        ]);
        $request->user()->diaries()->create([
            "title" => $validated["title"],
            "content" => $validated["content"],
            "date" => $validated["date"]
        ]);
        return redirect("/diaries");
    }

    public function edit(Diary $diary) {
        $this->authorizeOwner($diary);

        return view("diaries.edit", compact("diary"));
    }

    public function update(Request $request, Diary $diary) {
        $this->authorizeOwner($diary);

        $validated = $request->validate([

            'title' => ['required', 'max:100'],
            'content' => ['required', 'max:255'],
            'date' => ['required', 'date']

        ]);

        $diary->title = $validated['title'];
        $diary->content = $validated['content'];
        $diary->date = $validated['date'];
        $diary->save();

        return redirect("/diaries");
    }

    public function destroy(Diary $diary) {
        $this->authorizeOwner($diary);

        $diary->delete();
        return redirect("/diaries");
    }

    private function authorizeOwner(Diary $diary): void
    {
        abort_unless($diary->user_id === auth()->id(), 404);
    }
}
