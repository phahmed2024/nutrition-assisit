<!-- resources/views/notifications/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-bell"></i> Notifications</h5>
            @if(auth()->user()->unreadNotifications()->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-secondary">
                        <i class="fas fa-check-double"></i> Mark All Read
                    </button>
                </form>
            @endif
        </div>
        <div class="card-body">
            @php $notifications = auth()->user()->notifications()->paginate(20); @endphp
            
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                    <div class="list-group-item {{ is_null($notification->read_at) ? 'bg-light' : '' }}">
                        <div class="d-flex justify-content-between">
                            <div>
                                @if(!is_null($notification->read_at))
                                    <i class="fas fa-check-circle text-success"></i>
                                @else
                                    <i class="fas fa-circle text-primary" style="font-size: 10px;"></i>
                                @endif
                                
                                <strong>{{ $notification->data['message'] ?? 'Notification' }}</strong>
                            </div>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        
                        @if(isset($notification->data['visit_id']))
                            <div class="mt-2">
                                <a href="{{ route('visits.edit', $notification->data['visit_id']) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Complete Visit
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
                
                {{ $notifications->links() }}
            @else
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-3x text-muted"></i>
                    <h5 class="text-muted mt-3">No notifications</h5>
                    <p>You're all caught up!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection