@extends('layout')
@section('title', 'Серверы')
@section('content')
<div class="form-frame">
    <a class="back-link" href="{{ route('players.index') }}">← К списку игроков</a>
    <header class="page-head"><h1>Серверы<span>.</span></h1></header>

    <div class="stack">
        <form class="panel section-panel stack" method="post" action="{{ route('servers.store') }}">
            @csrf
            <label>Название нового сервера<input name="name" value="{{ old('name') }}" maxlength="100" required></label>
            <div><button class="button primary">Добавить сервер</button></div>
        </form>

        <form class="panel section-panel stack" method="post" action="{{ route('servers.default') }}">
            @csrf
            @method('PUT')
            <label>Сервер по умолчанию для новых анкет
                <select name="server">
                    <option value="">Не выбран</option>
                    @foreach($servers as $server)
                        <option value="{{ $server }}" @selected(old('server', $defaultServer) === $server)>{{ $server }}</option>
                    @endforeach
                </select>
            </label>
            <div><button class="button secondary">Сохранить</button></div>
        </form>
    </div>
</div>
@endsection
