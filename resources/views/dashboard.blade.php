@extends('layout')
@section('title', 'Обзор')
@section('content')
<section class="hero" aria-labelledby="dashboard-title">
    <div class="hero-copy">
        <h1 id="dashboard-title">Грехометр<span>.</span></h1>
        <a class="button primary" href="{{ route('players.create') }}"><span aria-hidden="true">+</span> Новая анкета</a>
    </div>
</section>

<div class="metrics">
    @foreach([
        ['◉', 'Анкеты', $playerCount, route('players.index')],
        ['☷', 'Вопросы', $questionCount, route('questions.index')],
        ['◩', 'Ответы', $answerCount, route('reports.answers')],
    ] as [$icon, $label, $total, $href])
        <a class="metric panel" href="{{ $href }}">
            <span class="metric-head"><span class="metric-icon" aria-hidden="true">{{ $icon }}</span>{{ $label }}</span>
            <strong>{{ number_format($total, 0, ',', ' ') }}</strong>
        </a>
    @endforeach
</div>

<div class="dash-grid">
    <section class="panel section-panel">
        <header class="section-head"><div><h2>Новые анкеты</h2><p>За последние 14 дней</p></div></header>
        @php($max = max(1, $activity->max('count')))
        <div class="activity-chart" aria-label="Количество добавленных анкет по дням">
            @foreach($activity as $day)
                <div class="chart-column" title="{{ $day['label'] }} — {{ $day['count'] }}">
                    <div class="chart-track" aria-hidden="true"><span style="--percent: {{ 100 * $day['count'] / $max }}%"></span></div>
                    <span class="sr-only">{{ $day['label'] }} — {{ $day['count'] }}</span>
                    @if($loop->even || $loop->first) <small aria-hidden="true">{{ $day['label'] }}</small> @else <small aria-hidden="true">&nbsp;</small> @endif
                </div>
            @endforeach
        </div>
    </section>
    <section class="panel section-panel">
    <header class="section-head"><h2>Последние игроки</h2><a class="link" href="{{ route('players.index') }}">Все анкеты ↗</a></header>
    @forelse($recent as $player)
        <a class="recent-row" href="{{ route('players.show', $player) }}">
            <span><strong>{{ $player->nickname ?? 'Без ника' }}</strong><small>{{ $player->interviewed_on?->format('d.m.Y') ?? $player->created_at->format('d.m.Y') }}</small></span>
            <span>{{ $player->answers_count }} отв. <span aria-hidden="true">→</span></span>
        </a>
    @empty
        <div class="empty compact"><p>Пока ни одной анкеты.</p><a class="link" href="{{ route('players.create') }}">Добавить первую</a></div>
    @endforelse
    </section>
</div>
<section class="dashboard-charts" aria-labelledby="charts-heading">
    <header class="section-head">
        <h2 id="charts-heading">Дашборды</h2>
        <a class="button secondary" href="{{ route('charts.create') }}">+ Диаграмма</a>
    </header>
    <div class="chart-grid">
        <section class="panel section-panel">
            <header class="section-head"><div><h2>Возраст игроков</h2><p>Полных лет на сегодня</p></div></header>
            @php($maxAgeCount = $ageCounts->max())
            @forelse($ageCounts as $age => $count)
                <div class="bar-row">
                    <div><span>{{ $age }}</span><strong>{{ $count }}</strong></div>
                    <div class="bar-track" aria-hidden="true"><span style="--percent: {{ 100 * $count / $maxAgeCount }}%"></span></div>
                </div>
            @empty
                <div class="empty compact"><p>Пока нет анкет с датой рождения.</p></div>
            @endforelse
            @if($playerCount > $ageCounts->sum())
                <p>Без рассчитанного возраста: {{ $playerCount - $ageCounts->sum() }}</p>
            @endif
        </section>
        @foreach($charts as $chart)
            @include('charts.card')
        @endforeach
    </div>
</section>
@endsection
