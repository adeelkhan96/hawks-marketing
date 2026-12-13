<?php

namespace App\Livewire\Admin;

use App\Models\ContactSubmission;
use Livewire\Attributes\Url;
use Livewire\Component;

class ContactSubmissions extends Component
{
    /** 'inbox' or 'spam' */
    #[Url]
    public string $folder = 'inbox';

    public ?int $viewingId = null;
    public ?int $confirmDeleteId = null;

    public function setFolder(string $folder): void
    {
        $this->folder          = $folder === 'spam' ? 'spam' : 'inbox';
        $this->viewingId       = null;
        $this->confirmDeleteId = null;
    }

    public function view(int $id): void
    {
        $this->viewingId       = $id;
        $this->confirmDeleteId = null;

        ContactSubmission::where('id', $id)->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function closeView(): void
    {
        $this->viewingId = null;
    }

    /** Open the next (+1) or previous (-1) message in the current folder. */
    public function step(int $direction): void
    {
        $ids = $this->folderQuery()->pluck('id')->all();
        $pos = array_search($this->viewingId, $ids, true);
        if ($pos === false) {
            return;
        }
        $next = $ids[$pos + ($direction > 0 ? 1 : -1)] ?? null;
        if ($next) {
            $this->view($next);
        }
    }

    public function markUnread(int $id): void
    {
        ContactSubmission::where('id', $id)->update(['read_at' => null]);
    }

    public function markSpam(int $id): void
    {
        $this->moveTo($id, true, 'marked as spam by admin');
    }

    public function markNotSpam(int $id): void
    {
        $this->moveTo($id, false, null);
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
    }

    public function cancelDelete(): void
    {
        $this->confirmDeleteId = null;
    }

    public function delete(int $id): void
    {
        $next = $this->neighbourOf($id);
        ContactSubmission::destroy($id);
        $this->confirmDeleteId = null;
        if ($this->viewingId === $id) {
            $next ? $this->view($next) : $this->viewingId = null;
        }
    }

    public function emptySpam(): void
    {
        ContactSubmission::where('is_spam', true)->delete();
        $this->viewingId = null;
    }

    public function render()
    {
        $submissions = $this->folderQuery()->get();
        $viewing     = $this->viewingId ? ContactSubmission::find($this->viewingId) : null;

        $ids      = $submissions->pluck('id')->all();
        $pos      = $viewing ? array_search($viewing->id, $ids, true) : false;
        $position = $pos === false ? null : ['index' => $pos + 1, 'total' => count($ids),
            'hasPrev' => $pos > 0, 'hasNext' => $pos < count($ids) - 1];

        $counts = [
            'inbox_unread' => ContactSubmission::inbox()->whereNull('read_at')->count(),
            'spam'         => ContactSubmission::where('is_spam', true)->count(),
        ];

        return view('livewire.admin.contact-submissions', compact('submissions', 'viewing', 'position', 'counts'));
    }

    private function folderQuery()
    {
        return ContactSubmission::where('is_spam', $this->folder === 'spam')->latest()->orderByDesc('id');
    }

    /** After a message leaves this folder, open the one below it (or above, at the end of the list). */
    private function moveTo(int $id, bool $spam, ?string $reason): void
    {
        $next = $this->neighbourOf($id);
        ContactSubmission::where('id', $id)->update(['is_spam' => $spam, 'spam_reason' => $reason]);
        if ($this->viewingId === $id) {
            $next ? $this->view($next) : $this->viewingId = null;
        }
    }

    private function neighbourOf(int $id): ?int
    {
        $ids = $this->folderQuery()->pluck('id')->all();
        $pos = array_search($id, $ids, true);
        if ($pos === false) {
            return null;
        }

        return $ids[$pos + 1] ?? $ids[$pos - 1] ?? null;
    }
}
