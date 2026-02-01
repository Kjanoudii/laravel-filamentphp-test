<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Todos</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen p-8">
<div class="max-w-2xl mx-auto">
<div class="flex items-center justify-between mb-8">
<h1 class="text-3xl font-bold">My Todos</h1>
</div>

@if ($todos->isEmpty())
<p class="text-gray-500 text-center mt-16">No todos yet. Create one!</p>
@else
<ul class="space-y-3">
@foreach ($todos as $todo)
<!-- Make the entire list item clickable -->
<a href="{{ route('todos.show', $todo->id) }}" class="block">
<li class="bg-gray-800 rounded-lg overflow-hidden flex justify-between hover:bg-gray-700 transition-colors cursor-pointer">
@if ($todo->image)
<img src="{{ asset('storage/' . $todo->image) }}" alt="{{ $todo->title }}" class="w-32 h-full object-cover">
@endif
<div class="p-4 flex-1">
<p class="{{ $todo->completed ? 'line-through text-gray-500' : 'text-white' }} font-medium">
{{ $todo->title }}
</p>
@if ($todo->description)
<p class="text-gray-400 text-sm mt-1">{{ strip_tags($todo->description) }}</p>
@endif
</div>
</li>
</a>
@endforeach
</ul>
@endif
</div>
</body>
</html>