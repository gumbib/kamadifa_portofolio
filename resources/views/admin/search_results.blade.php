@extends('layouts.app')

@section('PageTitle', 'Search Results')

@section('css')
<style>
    .search-header {
        margin-bottom: 20px;
    }
    .search-header h1 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
    }
    .search-section-card {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .search-section-card .card-header {
        font-weight: 600;
        border-radius: 8px 8px 0 0 !important;
    }
    .message-preview {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
@endsection

@section('content')
<div class="search-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-search mr-2"></i>Search Results</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 bg-transparent">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Search</li>
            </ol>
        </nav>
    </div>
    @if($query)
        <p class="text-muted mt-1">Showing results for: <strong>"{{ $query }}"</strong></p>
    @endif
</div>

@if(!$query)
    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i> Please enter a search keyword.
    </div>
@else
    {{-- Messages Results --}}
    <div class="card search-section-card">
        <div class="card-header bg-dark text-white">
            <h3 class="card-title"><i class="fas fa-envelope mr-2"></i>Messages ({{ $messages->count() }})</h3>
        </div>
        <div class="card-body p-0">
            @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 18%">Sender</th>
                            <th style="width: 22%">Email</th>
                            <th style="width: 20%">Subject</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $index => $msg)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $msg->sender_name }}</strong></td>
                            <td><a href="mailto:{{ $msg->sender_email }}">{{ $msg->sender_email }}</a></td>
                            <td>{{ $msg->subject ?? '-' }}</td>
                            <td class="message-preview">{{ $msg->message }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4 text-muted">
                <p>No messages found for "{{ $query }}".</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Blog Results --}}
    <div class="card search-section-card">
        <div class="card-header bg-warning">
            <h3 class="card-title"><i class="fas fa-newspaper mr-2"></i>Blog Posts ({{ $blogs->count() }})</h3>
        </div>
        <div class="card-body p-0">
            @if($blogs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 35%">Title</th>
                            <th>Description</th>
                            <th style="width: 12%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $index => $blog)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $blog->title }}</strong></td>
                            <td class="message-preview">{!! Str::limit(strip_tags($blog->post_description), 100) !!}</td>
                            <td>
                                <a href="{{ route('blog-edit', $blog->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4 text-muted">
                <p>No blog posts found for "{{ $query }}".</p>
            </div>
            @endif
        </div>
    </div>
@endif
@endsection
