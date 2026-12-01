@props(['sort', 'status'])

<div class="mx-auto p-10 bg-blue-100 rounded-lg flex flex-col gap-5">
    <div class="flex gap-5 flex-col">
        <span class="font-bold"> Сортировка по дате создания: </span>
        <a class="text-blue-500 hover:text-black focus:bg-blue-800 bg-blue-700 text-white py-2 px-4 rounded text-center" href="{{ route('reports.index', ['sort' => 'desc', 'status' => $status]) }}">
            сначала новые
        </a>
        <a class="text-blue-500 hover:text-black focus:bg-blue-800 bg-blue-700 text-white py-2 px-4 rounded text-center" href="{{ route('reports.index', ['sort' => 'asc', 'status' => $status]) }}">
            сначала старые
        </a>
    </div>
    <div class="flex gap-5 flex-col">
        <p class="font-bold">Фильтрация по статусу заявки:</p>
        <ul>
            @foreach ($statuses as $status)
                <li class="mb-5 flex justify-center">
                    <a class="text-blue-500 w-full hover:text-black focus:bg-blue-800 bg-blue-700 text-white py-2 px-4 rounded text-center" href="{{ route('reports.index', ['sort' => $sort, 'status' => $status->id]) }}">
                        {{ $status->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>