<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="">
    <x-app-layout>
    <h1 class="text-2xl font-bold mb-4 py-10 container mx-auto justify-center flex">Все заявки</h1> 
    <div class="mt-10 flex flex-col px-5 py-5 bg-blue-100 gap-5  mx-auto rounded-lg">
        <x-filter :sort=$sort :status=$status></x-filter>
    </div>

    <div class="flex mt-10 px-5">
    <a href="{{ route('create') }}" class="hover:text-black focus:bg-blue-800 text-white px-5 py-5 bg-blue-700 rounded-lg flex justify-center container mx-auto">Создать заявку</a>
    </div>

    <div class=" py-5 bg-blue-200 gap-10 mt-20 ">
        <div class="container mx-auto grid grid-cols-2 gap-10">
        
        @foreach ($reports as $report)
        <div class="px-4 py-4 border-2 rounded-2xl flex flex-col justify-between bg-blue-400 border-gray-500 gap-4">
            <div>
                <h1 class="text-xl font-bold border-b-2 border-gray-500"> <x-ionicon-car class="w-6 h-6"/> Номер автомобиля: {{ $report['number'] }}</h1>
                <h2 class="text-lg">Описание: {{ $report['description'] }}</h2>
                <h3 class="text-md">Дата создания: {{ $report['created_at'] }}</h3>
                <p class="text-sm">Статус: {{ $report->status?->name ?? 'не указан' }}</p>
            </div>
            
            <div class="flex gap-4 mt-4">
                <a href="{{ route('reports.edit', $report->id) }}" class="sm:px-3 sm:py-1 sm:text-[15px] bg-blue-500 rounded hover:text-white focus:bg-blue-800 text-[10px] px-1 py-2">Редактировать</a>

                <form method="POST" action="{{ route('reports.destroy', $report->id) }}">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="Удалить" class="sm:px-3 sm:py-1 sm:text-[15px] bg-blue-500 rounded hover:text-white focus:bg-blue-800 text-[10px] px-1 py-2">
                </form>
            </div>
        </div>
        @endforeach
        </div>  

    </div>
    <div class="flex justify-center mt-10">
        {{ $reports->appends(request()->query())->links('vendor.pagination.tailwind') }}
    </div>
    </x-app-layout>
</body>
</html>
