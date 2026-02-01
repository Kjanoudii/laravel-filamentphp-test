<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $todo->title }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen p-8">
<div class="max-w-2xl mx-auto">
<a href="/" class="text-gray-400 hover:text-white text-sm mb-6 inline-block">← Back</a>

<div class="bg-gray-800 rounded-lg overflow-hidden">
@if ($todo->image)
<img src="{{ asset('storage/' . $todo->image) }}" alt="{{ $todo->title }}" class="w-full h-64 object-cover">
@endif
<div class="p-6">
<div class="flex items-center justify-between mb-4">
<h1 class="text-2xl font-bold {{ $todo->completed ? 'line-through text-gray-500' : '' }}">{{ $todo->title }}</h1>
<span class="text-sm {{ $todo->completed ? 'text-green-400' : 'text-yellow-400' }}">
{{ $todo->completed ? 'Done' : 'Pending' }}
</span>
</div>
@if ($todo->description)
<div class="text-gray-400 prose prose-invert">
{!! Illuminate\Support\Str::markdown($todo->description) !!}
</div>
@endif
</div>
</div>
</div>
</body>
</html>