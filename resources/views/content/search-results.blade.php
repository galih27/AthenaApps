@extends('layouts.app')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Search Results</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Search Results</li>
                </ol>
            </div>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-search me-2"></i>
                            Search Results for: <strong>"{{ $searchTerm }}"</strong>
                        </h3>
                    </div>
                    <div class="card-body">
                        @if(empty($searchTerm))
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Please enter a search term to find menus.
                            </div>
                        @elseif(count($results) > 0)
                            <p class="text-muted mb-3">Found {{ count($results) }} result(s)</p>
                            <div class="list-group">
                                @foreach($results as $result)
                                    <a href="{{ $result['url'] }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                        <i class="bi {{ $result['icon'] }} me-3 fs-4 text-primary"></i>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center">
                                                <h5 class="mb-1 me-2">{{ $result['name'] }}</h5>
                                                @if(isset($result['similarity']))
                                                    @php
                                                        $similarity = round($result['similarity']);
                                                        $badgeClass = $similarity >= 90 ? 'bg-success' : ($similarity >= 70 ? 'bg-info' : 'bg-warning');
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }} text-white">
                                                        {{ $similarity }}% match
                                                    </span>
                                                @endif
                                            </div>
                                            @if(isset($result['parent']))
                                                <small class="text-muted">
                                                    <i class="bi bi-folder me-1"></i>
                                                    Parent: {{ $result['parent'] }}
                                                </small>
                                            @endif
                                            @if(isset($result['aliases']) && !empty($result['aliases']))
                                                <div class="mt-1">
                                                    <small class="text-muted">
                                                        <i class="bi bi-tags me-1"></i>
                                                        Aliases: 
                                                        @foreach($result['aliases'] as $index => $alias)
                                                            <span class="badge bg-secondary">{{ $alias }}</span>{{ $index < count($result['aliases']) - 1 ? ' ' : '' }}
                                                        @endforeach
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                        <i class="bi bi-chevron-right text-muted"></i>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                No menu found for "<strong>{{ $searchTerm }}</strong>". 
                                <br><br>
                                <strong>Suggestions:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Check your spelling</li>
                                    <li>Try using different keywords</li>
                                    <li>Try searching for: "service", "inventory", "widgets", "forms", "tables"</li>
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer">
                        <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content-->
@endsection
