@extends('layout')

@section('content')
    <h1>Панель администратора: Все заявки</h1>
    
    <p><a href="{{ route('admin.dashboard') }}">← Вернуться в админ-панель</a></p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($application->isEmpty())
        <p>Заявок пока нет.</p>
    @else
        <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Тема</th>
                    <th>Описание</th>
                    <th>Категория</th>
                    <th>Статус</th>
                    <th>Изменить статус</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($application as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->user->name }}<br><small>{{ $item->user->email }}</small></td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->category }}</td>
                        <td>
                            <strong style="color: 
                                @if($item->status == 'new') blue
                                @elseif($item->status == 'in_progress') orange
                                @elseif($item->status == 'completed') green
                                @elseif($item->status == 'rejected') red
                                @endif
                            ">
                                {{ $item->status }}
                            </strong>
                        </td>
                        <td>
                            <form action="{{ route('application.updateStatus', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <select name="status" required style="padding: 5px;">
                                    <option value="new" {{ $item->status == 'new' ? 'selected' : '' }}>Новая</option>
                                    <option value="in_progress" {{ $item->status == 'in_progress' ? 'selected' : '' }}>В работе</option>
                                    <option value="completed" {{ $item->status == 'completed' ? 'selected' : '' }}>Завершена</option>
                                    <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>Отклонена</option>
                                </select>
                                <button type="submit" style="padding: 5px 10px; margin-left: 5px;">Сохранить</button>
                            </form>
                        </td>
                        <td>{{ $item->created_at->format('d.m.Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection