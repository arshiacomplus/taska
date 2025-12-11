@extends('layouts.admin')
@section('title', $board->name)

@section('content')
    <div class="p-4">
        <h1>نام پروژه: {{ $board->name }}</h1>
        <p>توضیحات: {{ $board->description }}</p>
        <hr>
        <div style="display: flex; gap: 20px; overflow-x: auto;">
            @foreach($lists as $list)
                <div style="background: #ebecf0; width: 300px; padding: 10px; border-radius: 5px; flex-shrink: 0;">
                    <h3>{{ $list->name }}</h3>
                    <ul style="list-style: none; padding: 0;">
                        @foreach($list->cards as $card)
                            <li style="background: #fff; padding: 10px; margin-bottom: 5px; border-radius: 3px; box-shadow: 0 1px 0 rgba(9,30,66,.25);">
                                {{ $card->title }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
@endsection