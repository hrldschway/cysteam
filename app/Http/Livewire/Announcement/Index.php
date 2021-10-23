<?php

namespace App\Http\Livewire\Announcement;

use App\Models\Announcement;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function updateSearch()

    {
        $this->resetPage();
    }

    public function render()
    {
        $announcements = Announcement::searchAnnouncements($this->search)->orderByDesc('created_at')->paginate(5);

        return view('livewire.announcement.index', compact('announcements'));
    }
}
