@extends('layouts.app')

@section('content')
<div class="container py-8">
  <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-8">
    <div>
      <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Каталог мультсериалов</h1>
      <p class="text-zinc-400 mt-2">Найди любимый тайтл — красиво, быстро и удобно.</p>
    </div>

    <form method="GET" action="{{ route('catalog') }}" class="grid grid-cols-2 md:flex gap-3">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск..."
             class="w-full md:w-64 bg-zinc-900 border-zinc-800 rounded-xl">
      <select name="genre" class="bg-zinc-900 border-zinc-800 rounded-xl">
        <option value="">Все жанры</option>
        <option value="Комедия" @selected(request('genre')==='Комедия')>Комедия</option>
        <option value="Приключения" @selected(request('genre')==='Приключения')>Приключения</option>
        <option value="Фэнтези" @selected(request('genre')==='Фэнтези')>Фэнтези</option>
      </select>
      <select name="year" class="bg-zinc-900 border-zinc-800 rounded-xl">
        <option value="">Все годы</option>
        @for ($y = now()->year; $y >= 1990; $y--)
          <option value="{{ $y }}" @selected(request('year')==$y)>{{ $y }}</option>
        @endfor
      </select>
      <button class="px-5 py-2.5 rounded-xl bg-accent font-semibold hover:opacity-90">Фильтр</button>
      @if(request()->hasAny(['search','genre','year']))
      <a href="{{ route('catalog') }}" class="px-5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-800">Сброс</a>
      @endif
    </form>
  </div>

  @if($shows->count() === 0)
    <div class="text-zinc-400">Ничего не найдено. Попробуй изменить фильтры.</div>
  @endif

  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5">
    @foreach ($shows as $show)
      <a href="{{ route('show', $show->id) }}" class="card group">
        <div class="relative">
          <img
            src="{{ $show->cover_url }}"
            alt="{{ $show->title }}"
            class="card-cover group-hover:scale-[1.03] transition"
            loading="lazy"
            onerror="this.src='https://via.placeholder.com/600x800?text=No+Cover';"
          />
          <div class="absolute top-3 left-3 badge">⭐ {{ number_format($show->rating ?? 0, 1) }}</div>
          @if($show->release_year)
            <div class="absolute top-3 right-3 badge bg-white/10 text-white">
              {{ $show->release_year }}
            </div>
          @endif
          <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/70 to-transparent">
            <h3 class="text-sm font-semibold line-clamp-2">{{ $show->title }}</h3>
            @if($show->genre)
              <p class="text-xs text-zinc-300 line-clamp-1 mt-0.5">{{ $show->genre }}</p>
            @endif
          </div>
        </div>
      </a>
    @endforeach
  </div>

  @if(method_exists($shows, 'links'))
    <div class="mt-8">
      {{ $shows->links() }}
    </div>
  @endif
</div>
@endsection
