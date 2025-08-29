{{-- قائمة رسائل مختصرة قابلة لإعادة الاستخدام --}}
<ul class="list-group list-group-flush message-list">
    @forelse(($latestMessages ?? []) as $msg)
        <li class="list-group-item d-flex gap-3 align-items-start">
            <img src="{{ $msg->sender_avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($msg->sender_name ?? 'Teacher') }}"
                 class="rounded-circle flex-shrink-0" width="40" height="40" alt="avatar">
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-semibold">{{ $msg->sender_name ?? '—' }}</div>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($msg->created_at)->diffForHumans() }}</small>
                </div>
                <div class="{{ ($msg->is_read ?? false) ? 'text-muted' : 'fw-medium' }} msg-snippet">
                    {{ \Illuminate\Support\Str::limit($msg->snippet ?? $msg->body, 80) }}
                </div>
                <div class="mt-2 d-flex gap-2">
                    <a href="{{ route('student.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-primary">فتح</a>
                    <a href="{{ route('student.messages.reply', $msg->id) }}" class="btn btn-sm btn-outline-success">رد</a>
                </div>
            </div>
        </li>
    @empty
        <li class="list-group-item text-muted">لا توجد رسائل بعد.</li>
    @endforelse
</ul>
