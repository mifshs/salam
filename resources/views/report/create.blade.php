<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание заявки</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-app-layout>
    <div class="flex flex-col items-center justify-center min-h-screen bg-blue-200">
        <form method="POST" action="{{ route('reports.store') }}">
            @csrf
            <input type="text" placeholder="Номер авто" name="number" class="border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            <input type="text" placeholder="Описание заявки" name="description" class="border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            <input type="submit" value="Создать заявку" class="bg-blue-500 hover:bg-blue-700 focus:bg-blue-800 focus:text-black text-white font-bold py-2 px-4 rounded">
        </form>
    </div>
    </x-app-layout>
</body>
</html>