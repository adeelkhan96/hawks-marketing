<div
  x-data
  x-on:keydown.window="
    if (['INPUT','TEXTAREA','SELECT'].includes($event.target.tagName)) return;
    if (['ArrowDown','j'].includes($event.key)) { $event.preventDefault(); $wire.step(1) }
    if (['ArrowUp','k'].includes($event.key))   { $event.preventDefault(); $wire.step(-1) }
    if ($event.key === 'Escape') $wire.closeView()
  ">
  <style>
    .inbox-tabs { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; align-items:center; }
    .inbox-tab { border:1px solid #e5e7eb; background:#fff; color:#374151; border-radius:8px; padding:7px 14px; font-size:13px; font-weight:600; cursor:pointer; }
    .inbox-tab.active { background:#212741; color:#fff; border-color:#212741; }
    .inbox-tab .count { background:#f1a51e; color:#fff; border-radius:10px; padding:1px 7px; font-size:11px; margin-left:6px; }
    .inbox-row { cursor:pointer; }
    .inbox-row:hover td { background:#f8f9fc; }
    .inbox-row.is-open td { background:#fff3e0 !important; }
    .inbox-row.is-unread td { font-weight:600; }
    .inbox-preview { display:block; font-size:12px; color:#9ca3af; font-weight:400; max-width:420px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .spam-note { background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; border-radius:8px; padding:8px 12px; font-size:12px; margin-bottom:14px; }
    .kbd { display:inline-block; border:1px solid #d1d5db; border-bottom-width:2px; border-radius:4px; padding:0 5px; font-size:11px; color:#6b7280; background:#fff; }
    @media (min-width: 992px) { .reading-pane { position:sticky; top:20px; } }
  </style>

  {{-- Delete confirm modal --}}
  @if($confirmDeleteId)
    <div class="modal-overlay">
      <div class="modal-box">
        <h5><i class="fas fa-trash-alt me-2 text-danger"></i>Delete Submission</h5>
        <p class="text-muted" style="font-size:14px;">This message will be permanently deleted and cannot be recovered.</p>
        <div class="d-flex gap-2 mt-4">
          <button wire:click="delete({{ $confirmDeleteId }})" class="btn btn-danger btn-sm">
            <i class="fas fa-trash-alt me-1"></i> Delete
          </button>
          <button wire:click="cancelDelete" class="btn btn-secondary btn-sm">Cancel</button>
        </div>
      </div>
    </div>
  @endif

  <div class="inbox-tabs">
    <button type="button" wire:click="setFolder('inbox')" class="inbox-tab {{ $folder === 'inbox' ? 'active' : '' }}">
      <i class="fas fa-inbox me-1"></i> Inbox
      @if($counts['inbox_unread'] > 0)<span class="count">{{ $counts['inbox_unread'] }} new</span>@endif
    </button>
    <button type="button" wire:click="setFolder('spam')" class="inbox-tab {{ $folder === 'spam' ? 'active' : '' }}">
      <i class="fas fa-ban me-1"></i> Spam
      @if($counts['spam'] > 0)<span class="count" style="background:#9ca3af;">{{ $counts['spam'] }}</span>@endif
    </button>
    <span class="ms-auto d-none d-md-inline" style="font-size:12px;color:#9ca3af;">
      Click a message to open it · <span class="kbd">↑</span> <span class="kbd">↓</span> previous / next · <span class="kbd">Esc</span> close
    </span>
  </div>

  <div class="row g-4">

    {{-- Message list --}}
    <div class="{{ $viewing ? 'col-lg-5' : 'col-lg-12' }}">
      <div class="admin-card" style="margin-bottom:0;">
        @if($folder === 'spam')
          <div class="spam-note d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <span>Messages the filter flagged as sales pitches or junk. Open one and press <strong>Not spam</strong> if it is a real enquiry.</span>
            @if($submissions->isNotEmpty())
              <button wire:click="emptySpam" wire:confirm="Delete all {{ $submissions->count() }} spam messages permanently?" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-trash-alt me-1"></i> Empty spam
              </button>
            @endif
          </div>
        @endif

        @if($submissions->isEmpty())
          <div class="text-center py-5 text-muted">
            <i class="fas {{ $folder === 'spam' ? 'fa-ban' : 'fa-inbox' }} fa-3x mb-3 d-block" style="opacity:.3;"></i>
            <p class="mb-0">{{ $folder === 'spam' ? 'No spam.' : 'No messages yet.' }}</p>
          </div>
        @else
          <div style="overflow-x:auto;">
            <table class="admin-table">
              <thead>
                <tr>
                  <th></th>
                  <th>From</th>
                  @unless($viewing)<th>Subject</th>@endunless
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                @foreach($submissions as $sub)
                  <tr wire:key="sub-{{ $sub->id }}" wire:click="view({{ $sub->id }})"
                      class="inbox-row {{ $sub->isRead() ? '' : 'is-unread' }} {{ $viewing && $viewing->id === $sub->id ? 'is-open' : '' }}">
                    <td style="width:8px; padding-right:0;">
                      @if(!$sub->isRead())
                        <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#f1a51e;"></span>
                      @endif
                    </td>
                    <td>
                      {{ $sub->name }}
                      <span class="inbox-preview">{{ $sub->email }}</span>
                    </td>
                    @unless($viewing)
                      <td>
                        <span style="font-size:13px;color:#374151;">{{ $sub->subject ?: '(no subject)' }}</span>
                        <span class="inbox-preview">{{ \Illuminate\Support\Str::limit($sub->message, 90) }}</span>
                      </td>
                    @endunless
                    <td style="font-size:12px; color:#9ca3af; white-space:nowrap;">{{ $sub->created_at->format('M d, Y') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    {{-- Reading pane --}}
    @if($viewing)
      <div class="col-lg-7">
        <div class="admin-card reading-pane" style="margin-bottom:0;">
          <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
            <div>
              <h5 class="mb-1">{{ $viewing->subject ?: '(no subject)' }}</h5>
              <p class="text-muted mb-0" style="font-size:13px;">{{ $viewing->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
            <div class="d-flex align-items-center gap-1" style="white-space:nowrap;">
              @if($position)
                <span style="font-size:12px;color:#9ca3af;margin-right:6px;">{{ $position['index'] }} of {{ $position['total'] }}</span>
                <button wire:click="step(-1)" class="btn btn-sm btn-outline-secondary" title="Previous (↑)" @disabled(!$position['hasPrev'])><i class="fas fa-chevron-up"></i></button>
                <button wire:click="step(1)" class="btn btn-sm btn-outline-secondary" title="Next (↓)" @disabled(!$position['hasNext'])><i class="fas fa-chevron-down"></i></button>
              @endif
              <button wire:click="closeView" class="btn btn-sm btn-outline-secondary ms-1" title="Close (Esc)"><i class="fas fa-times"></i></button>
            </div>
          </div>

          @if($viewing->is_spam && $viewing->spam_reason)
            <div class="spam-note"><i class="fas fa-ban me-1"></i> Flagged as spam: {{ $viewing->spam_reason }}</div>
          @endif

          <div class="content-section-card mb-3">
            <div class="row g-2" style="font-size:13px;">
              <div class="col-sm-6">
                <span class="content-key" style="width:auto; padding-top:0;">Name</span>
                <span class="ms-2">{{ $viewing->name }}</span>
              </div>
              <div class="col-sm-6">
                <span class="content-key" style="width:auto; padding-top:0;">Email</span>
                <a href="mailto:{{ $viewing->email }}" class="ms-2" style="color:#f1a51e;">{{ $viewing->email }}</a>
              </div>
              @if($viewing->phone)
              <div class="col-sm-6">
                <span class="content-key" style="width:auto; padding-top:0;">Phone</span>
                <a href="tel:{{ $viewing->phone }}" class="ms-2">{{ $viewing->phone }}</a>
                @php $wa = preg_replace('/\D+/', '', $viewing->phone); $wa = str_starts_with($wa, '0') ? '92' . substr($wa, 1) : $wa; @endphp
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="ms-2" style="color:#25d366;" title="Open in WhatsApp"><i class="fab fa-whatsapp"></i></a>
              </div>
              @endif
            </div>
          </div>

          <div style="background:#f8f9fc; border-radius:10px; padding:18px 20px; border:1px solid #ebebeb; font-size:14px; line-height:1.7; white-space:pre-wrap; color:#333; max-height:50vh; overflow:auto;">{{ $viewing->message ?: '(no message)' }}</div>

          <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="mailto:{{ $viewing->email }}?subject={{ rawurlencode('Re: ' . ($viewing->subject ?: 'Your enquiry')) }}" class="btn btn-admin btn-sm">
              <i class="fas fa-reply me-1"></i> Reply via Email
            </a>
            @if($viewing->isRead())
              <button wire:click="markUnread({{ $viewing->id }})" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-envelope me-1"></i> Mark Unread
              </button>
            @endif
            @if($viewing->is_spam)
              <button wire:click="markNotSpam({{ $viewing->id }})" class="btn btn-sm btn-outline-success">
                <i class="fas fa-check me-1"></i> Not spam
              </button>
            @else
              <button wire:click="markSpam({{ $viewing->id }})" class="btn btn-sm btn-outline-warning">
                <i class="fas fa-ban me-1"></i> Spam
              </button>
            @endif
            <button wire:click="confirmDelete({{ $viewing->id }})" class="btn btn-sm btn-outline-danger ms-auto">
              <i class="fas fa-trash-alt me-1"></i> Delete
            </button>
          </div>
        </div>
      </div>
    @endif

  </div>
</div>
