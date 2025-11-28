@extends('layouts.app')
@section('content')

@include('components.alerts')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="mb-2 card-header row d-flex" style="background: none">
                <div class="col-md-6">
                    <h4 class="font-weight-bold text-primary">
                        <strong>عرض المقال</strong>
                    </h4>
                </div>
            </div>

            <div class="card-body">
                <h3>{{ $post->title }}</h3>
                <p><strong>القسم:</strong> {{ optional($post->category)->name ?? '-' }}</p>
                @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="featured" style="max-width:300px">
                @endif
                <hr>
                <div>{!! $post->content !!}</div>
                <hr>
                <a href="{{ route('posts.index') }}" class="btn btn-primary">رجوع</a>
            </div>

        </div>
    </div>
</div>

@endsection
