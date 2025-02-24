@extends('layouts.admin')

@section('title', 'Post Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('posts.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Post Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('posts.details', ['postId' => $post->id], key('post-details-' . $loan->id))
@endsection
