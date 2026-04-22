@extends('layouts.app')

@section('PageTitle', __('messages.dashboard'))

@section('css')
<style>
    .small-box {
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        transition: transform 0.2s ease;
    }
    .small-box:hover {
        transform: translateY(-3px);
    }
    .small-box .icon {
        position: absolute;
        top: 12px;
        right: 15px;
        font-size: 60px;
        opacity: 0.15;
        transition: opacity 0.3s;
    }
    .small-box:hover .icon {
        opacity: 0.3;
    }
    .small-box .inner h3 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 2px;
    }
    .small-box .inner p {
        font-size: 0.95rem;
    }
    .small-box .small-box-footer {
        display: block;
        text-align: center;
        padding: 6px 0;
        color: rgba(255,255,255,0.8);
        background: rgba(0,0,0,0.1);
        text-decoration: none;
        font-size: 0.85rem;
        transition: background 0.2s;
    }
    .small-box .small-box-footer:hover {
        background: rgba(0,0,0,0.2);
        color: #fff;
    }
    .dashboard-header {
        margin-bottom: 20px;
    }
    .dashboard-header h1 {
        font-size: 1.6rem;
        font-weight: 600;
        color: #333;
    }
    .recent-messages-card {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .recent-messages-card .card-header {
        background: linear-gradient(135deg, #343a40, #495057);
        color: #fff;
        border-radius: 8px 8px 0 0 !important;
        font-weight: 600;
    }
    .table-hover tbody tr {
        transition: background 0.15s;
    }
    .message-preview {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .badge-count {
        font-size: 0.75rem;
    }
    #usersModal .modal-header {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: #fff;
    }
    #usersModal .modal-header .close {
        color: #fff;
        opacity: 0.8;
    }
</style>
@endsection

@section('content')
<div class="dashboard-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tachometer-alt mr-2"></i>{{ __('messages.dashboard') }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 bg-transparent">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('messages.home') }}</a></li>
                <li class="breadcrumb-item active">{{ __('messages.summary') }}</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row">
    {{-- Total Users --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalUsers }}</h3>
                <p>{{ __('messages.total_users') }}</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="#" class="small-box-footer" data-toggle="modal" data-target="#usersModal">
                {{ __('messages.view_all') }} <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    {{-- Total Categories --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalCategories }}</h3>
                <p>{{ __('messages.total_categories') }}</p>
            </div>
            <div class="icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <a href="{{ route('portfolio-show') }}" class="small-box-footer">
                {{ __('messages.view') }} <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    {{-- Total Blog Posts --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalBlogPosts }}</h3>
                <p>{{ __('messages.total_blog_posts') }}</p>
            </div>
            <div class="icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <a href="{{ route('blog-show') }}" class="small-box-footer">
                {{ __('messages.view') }} <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>

    {{-- Total Messages --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalMessages }}</h3>
                <p>{{ __('messages.total_messages') }}</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope"></i>
            </div>
            <a href="{{ route('contact-show') }}" class="small-box-footer">
                {{ __('messages.view') }} <i class="fas fa-arrow-circle-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

{{-- Recent Messages --}}
<div class="row mt-3">
    <div class="col-12">
        <div class="card recent-messages-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-inbox mr-2"></i>{{ __('messages.recent_messages') }}</h3>
                <div class="card-tools">
                    <a href="{{ route('contact-show') }}" class="btn btn-sm btn-outline-light">
                        {{ __('messages.view_all') }}
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($recentMessages->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 18%">{{ __('messages.sender') }}</th>
                                <th style="width: 22%">{{ __('messages.email') }}</th>
                                <th style="width: 20%">{{ __('messages.subject') }}</th>
                                <th>{{ __('messages.message') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMessages as $index => $msg)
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
                    <i class="fas fa-inbox fa-2x mb-2"></i>
                    <p>{{ __('messages.no_messages_yet') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Users Modal --}}
<div class="modal fade" id="usersModal" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="usersModalLabel">
                    <i class="fas fa-users mr-2"></i>{{ __('messages.registered_users') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 8%">#</th>
                                <th style="width: 25%">{{ __('messages.username') }}</th>
                                <th style="width: 30%">{{ __('messages.name') }}</th>
                                <th>{{ __('messages.email') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allUsers as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><code>{{ $user->username }}</code></td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection
