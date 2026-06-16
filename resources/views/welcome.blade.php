<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'TodoApp') }}</title>
    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
            <div class="px-8 pt-8 pb-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">My Tasks</h1>
                    <p class="text-slate-600 text-sm mt-2">Keep track of your daily objectives</p>
                </div>
                <div>
                    <span class="inline-block px-3 py-1 bg-red-50 border border-red-100 rounded-full text-red-800 text-xs font-semibold">
                        {{ $todos->where('is_completed', false)->count() }} Tasks remaining
                    </span>
                </div>
            </div>

            @csrf
            <form method="POST" action="{{ route('todos.store') }}" class="px-8 py-5 bg-slate-50 border-b border-slate-100">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <input
                            type="text"
                            name="title"
                            placeholder="Add a new task..."
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white text-slate-900 placeholder-slate-400"
                        >
                    </div>
                    <button
                        type="submit"
                        class="py-2.5 px-6 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition transform hover:scale-105 active:scale-95 shadow-md whitespace-nowrap"
                    >
                        Add Task
                    </button>
                </div>
            </form>
            <ul class="divide-y divide-slate-100">
            @foreach($todos as $todo)
                <li class="px-8 py-4.5 flex items-center justify-between hover:bg-slate-50/50 transition group">
                    
                    @if(request('edit_id') != $todo->id)
                        <label class="flex items-center space-x-3.5 cursor-pointer flex-1">
                            <form method="POST" action="{{ route('todos.update', $todo) }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-4 h-4 border border-slate-300 rounded text-blue-600 focus:ring-2 focus:ring-blue-500 cursor-pointer flex items-center justify-center">
                                    @if($todo->is_completed)
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3 h-3 text-blue-600">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @endif
                                </button>
                            </form>
                            
                            <span class="text-sm font-medium transition {{ $todo->is_completed ? 'text-slate-400 line-through' : 'text-slate-700 group-hover:text-slate-900' }}">
                                {{ $todo->title }}
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $todo->is_completed ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $todo->is_completed ? 'Completed' : 'Pending' }}
                            </span>
                        </label>
                    @else
                        <form method="POST" action="{{ route('todos.update', $todo) }}" class="flex items-center space-x-3 flex-1 mr-4">
                            @csrf
                            @method('PUT')
                            <input 
                                type="text" 
                                name="title" 
                                value="{{ old('title', $todo->title) }}" 
                                required 
                                autofocus
                                class="flex-1 px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-slate-900"
                            >
                            <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-md shadow-sm transition">
                                Save
                            </button>
                            <a href="{{ route('home') }}" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold rounded-md transition">
                                Cancel
                            </a>
                        </form>
                    @endif
                    <div class="flex items-center space-x-1">
                        @if(request('edit_id') != $todo->id)
                            <a href="{{ route('home', ['edit_id' => $todo->id]) }}" class="text-slate-400 hover:text-blue-500 transition sm:opacity-0 group-hover:opacity-100 p-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 1 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>

                            <form action="{{ route('todos.destroy', $todo) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-500 transition sm:opacity-0 group-hover:opacity-100 p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.34 9m-4.78 0L9 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                </li>
            @endforeach
            </ul>

            <div class="px-8 py-6 bg-slate-50 rounded-b-2xl border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <p class="text-slate-600 text-sm">
                    Have you finished your tasks for today?
                </p>
                <div class="flex items-center space-x-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-blue-600 hover:text-blue-700 font-semibold transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-500 text-xs mt-6">
            TodoApp © 2026 — Clean, responsive milestone tracking.
        </p>
    </div>
</body>
</html>