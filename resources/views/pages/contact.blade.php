@extends('layouts.app')

@section('title', 'Liên hệ')
@section('description', 'Cách liên hệ với Trợ Lý Vvc để góp ý hoặc báo lỗi.')

@section('content')
    @php
        $channels = array_filter([
            'Email' => \App\Models\Setting::get('email'),
            'Zalo' => \App\Models\Setting::get('zalo'),
            'Facebook' => \App\Models\Setting::get('facebook'),
        ]);
    @endphp

    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <h1>Liên hệ</h1>
                <p>Góp ý, báo lỗi hay câu hỏi về Trợ Lý Vvc đều được hoan nghênh.</p>
            </div>

            @if ($channels !== [])
                <div class="grid grid-3">
                    @foreach ($channels as $label => $value)
                        <div class="card reveal" style="--d:{{ $loop->index * 80 }}ms">
                            <h3>{{ $label }}</h3>
                            <p>{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal">Thông tin liên hệ đang được cập nhật.</div>
            @endif
        </div>
    </section>
@endsection
