<?php

namespace App\Http\Livewire\Assets;

use App\Models\Asset;
use App\Models\Comment;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'selectedNav' => ['except' => 'maintenances']
    ];

    public $asset;
    public $selectedNav = 'maintenances';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function changeNavDisplay($value)
    {
        $this->selectedNav = $value;
    }

    public function mount($assetId)
    {
        $this->asset = Asset::find($assetId);
    }

    public function render()
    {
        $commentsCount = Comment::where('commentable_id', $this->asset->id)
            ->where('commentable_type', get_class($this->asset))->count();

        return view('livewire.assets.details', 
            compact('commentsCount'));
    }
}
