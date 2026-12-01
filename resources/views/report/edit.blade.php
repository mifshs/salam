<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=s, initial-scale=1.0">
    <title>Создание заявки</title>
</head>
<body>
    <x-app-layout>
        <div class="flex flex-col items-center justify-center px-5 min-h-screen container mx-auto">
            <form method="POST" action="{{ route('reports.update', $report->id) }}">
                @csrf
                @method('PUT')
                <h1 class="text-2xl font-bold mb-4">Номер автомобиля:  <span class="text-blue-500">{{ $report['number'] }}</span></h1>
                <h2 class="text-xl font-semibold mb-4 max-w-2xl">Описание:  <span class="text-blue-500">{{ $report['description'] }}</span></h2>
                <input type="text" placeholder="Номер авто" name="number" class="border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <input type="text" placeholder="Описание заявки" name="description" class="border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <input type="submit" value="Обновить" class="bg-blue-500 hover:bg-blue-700 focus:bg-blue-800 focus:text-black text-white font-bold py-2 px-4 rounded">
            </form>
        </div>
    </x-app-layout>
</body>
</html>