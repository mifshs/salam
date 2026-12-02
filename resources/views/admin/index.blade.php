<x-app-layout>
    <h1 class="text-2xl font-bold m-10 container mx-auto">Административная панель</h1>

            <div class="grid grid-cols-4 gap-10 container mx-auto">
                @foreach($reports as $report)
                <div class="border border-black p-5 rounded-xl border-1 bg-blue-400">
                    <div>
                        ФИО
                        <h1>{{$report->user_id}}</h1>
                    </div>
                    <div class="">
                        Текст заявления
                        <h2>{{$report->description}}</h2>
                    </div>
                    <div>
                        Номер автомобиля
                        <h2>{{$report->number}}</h2>
                    </div>
                    <form action="{{route('reports.status.update', $report->id)}}" method="POST" class="status-form">
                        @method('patch')
                        @csrf
                        <div>
                        Статус заявки
                        <select name="status_id" id="status_id" class="h-10 bg-blue-300">
                            @foreach($statuses as $status)
                            <option value="{{$status->id}}" {{$status->id === $report->status_id ? 'selected' : ''}} {{ $status->id === 1 ? 'disabled' : '' }} >
                                {{$status->name}}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    </form>
                </div>
                @endforeach
            </div>
        </form>
    </div>
</x-app-layout>