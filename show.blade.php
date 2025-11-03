@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex flex-col md:flex-row">
        <img src="{{ $show->cover_url }}" alt="{{ $show->title }}" class="w-full md:w-1/3 h-96 object-cover rounded-lg" loading="lazy">
        <div class="w-full md:w-2/3 md:pl-6 mt-4 md:mt-0">
            <h2 class="text-3xl font-bold">{{ $show->title }}</h2>
            <p class="text-sm text-gray-400">{{ $show->genre }} ({{ $show->release_year }})</p>
            <p class="mt-2">{{ $show->description }}</p>
            <p class="mt-2">Рейтинг: {{ number_format($show->rating, 1) }}/10 ({{ $show->ratings->count() }} голосов)</p>
            
            @auth
                <form action="/ratings" method="POST" class="mt-2">
                    @csrf
                    <input type="hidden" name="show_id" value="{{ $show->id }}">
                    <select name="rating" class="p-2 bg-gray-800 rounded text-white">
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="p-2 bg-accent text-white rounded ml-2">Оценить</button>
                </form>
                <button onclick="addToFavorites({{ $show->id }})" class="mt-2 p-2 bg-accent text-white rounded">Добавить в избранное</button>
            @else
                <p class="mt-2 text-sm"><a href="/login" class="text-accent">Войдите</a>, чтобы оценить или добавить в избранное.</p>
            @endauth
        </div>
    </div>

    <h3 class="text-2xl font-bold mt-8">Эпизоды</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-4">
        @foreach ($show->episodes as $episode)
            <div class="bg-gray-800 rounded-lg p-4 hover:scale-105 transition-transform duration-300">
                <h4 class="text-lg font-bold">{{ $episode->episode_title }}</h4>
                <p class="text-sm text-gray-400">Сезон {{ $episode->season }}, Серия {{ $episode->episode_number }}</p>
                <a href="/episodes/{{ $episode->id }}" class="mt-2 inline-block text-accent">Смотреть</a>
            </div>
        @endforeach
    </div>

    <h3 class="text-2xl font-bold mt-8">Комментарии</h3>
    @auth
        <form action="/comments" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="show_id" value="{{ $show->id }}">
            <input type="text" name="user_name" placeholder="Имя" class="p-2 bg-gray-800 rounded w-full text-white" value="{{ auth()->user()->name }}" readonly>
            <textarea name="comment_text" placeholder="Ваш комментарий" class="p-2 bg-gray-800 rounded w-full mt-2 text-white" required></textarea>
            <button type="submit" class="mt-2 p-2 bg-accent text-white rounded">Отправить</button>
        </form>
    @else
        <p class="mt-4"><a href="/login" class="text-accent">Войдите</a>, чтобы оставить комментарий.</p>
    @endauth
    <div class="mt-4">
        @foreach ($show->comments as $comment)
            <div class="bg-gray-800 p-4 rounded-lg mb-2">
                <p class="font-bold">{{ $comment->user_name }}</p>
                <p>{{ $comment->comment_text }}</p>
                <p class="text-sm text-gray-400">{{ $comment->created_at->diffForHumans() }}</p>
            </div>
        @endforeach
    </div>

    <h3 class="text-2xl font-bold mt-8">Рекомендации</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-4" id="recommendations"></div>

    <div class="mt-8 bg-gray-800 p-4 rounded-lg">
        <div class="w-full h-24 bg-gray-600 text-center">AdSense 728x90</div>
    </div>
</div>

<script>
    function addToFavorites(showId) {
        fetch('/favorites', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ show_id: showId })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
        });
    }

    fetch('/api/recommendations/{{ $show->id }}')
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('recommendations');
            data.forEach(show => {
                grid.innerHTML += `
                    <div class="bg-gray-800 rounded-lg overflow-hidden hover:scale-105 transition-transform duration-300">
                        <img src="${show.cover_url}" alt="${show.title}" class="w-full h-48 object-cover" loading="lazy">
                        <div class="p-4">
                            <h4 class="text-lg font-bold">${show.title}</h4>
                            <p class="text-sm text-gray-400">${show.genre} (${show.release_year})</p>
                            <a href="/shows/${show.id}" class="mt-2 inline-block text-accent">Смотреть</a>
                        </div>
                    </div>
                `;
            });
        });
</script>

<style>
    .hover\:scale-105:hover { transform: scale(1.05); }
</style>
@endsection
