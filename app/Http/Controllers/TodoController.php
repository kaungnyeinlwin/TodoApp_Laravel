<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function store(Request $request){
        $data = $request->validate([
            'title' => ['required','string','max:255'],
        ]);

        Todo::create([
            'title' => $data['title'],
            'user_id' => auth()->user()->id,
        ]);

        return redirect()->route('home');
    }

    public function update(Request $request, Todo $todo){
        if ($request->has('title')) {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
            ]);

            $todo->update([
                'title' => $data['title']
            ]);
        } else {
            $todo->update([
                'is_completed' => !$todo->is_completed,
            ]);
        }

        return redirect()->route('home');
    }

    public function destroy(Todo $todo){
        $todo->delete();

        return redirect()->route('home');
    }

    public function edit(Todo $todo){
        return redirect()->route('home')->with('editTodo', $todo);
    }
}