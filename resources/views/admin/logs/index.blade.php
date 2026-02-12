@extends('admin.dashboard.layout', ['title' => 'Laravel Logs'])

@section('content')
    <main class="body-wrapper">
        <div class="page-wrapper">
            <div class="row pt-3 mb-3">
                <div class="col-12">
                    <h1 class="m-0">Laravel Logs</h1>
                </div>
            </div>

            @if ($logFiles->isEmpty())
                <div class="card">
                    <div class="card-body">
                        <p class="mb-0">No log files found in <code>storage/logs</code>.</p>
                    </div>
                </div>
            @else
                @foreach ($logFiles as $log)
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>{{ $log['name'] }}</strong>
                            <small>
                                {{ $log['modified_at'] }} | {{ $log['size_kb'] }} KB
                            </small>
                        </div>
                        <div class="card-body p-0">
                            <pre class="m-0 p-3" style="max-height: 500px; overflow: auto; white-space: pre-wrap;">{{ $log['content'] }}</pre>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </main>
@endsection
