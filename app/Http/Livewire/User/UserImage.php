<?php

namespace App\Http\Livewire\User;

use App\Models\File;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UserImage extends Component
{
    use LivewireAlert;

    public $userId;

    protected function getListeners()
    {
        return [
            'deleteFile',
            'refresh' => '$refresh'
        ];
    }

    protected function getFiles(): Paginator
    {
        $file = File::where('file_id', $this->userId)->where('file_type', User::class)
            ->whereNull('source_type')->first();
        return $file;
    }

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function saveImage($userId)
    {
        $user = User::find($userId);
        $user->image = $user->file->url;
        $user->save();
    }

    public function confirmDeleteFile(File $file)
    {
        $this->alert('warning', 'Remove Image', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Are you sure you want to do this. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['fileId' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.fileId'))) {
            $file->delete();
        }

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The image has been removed.',
        ]);
    }

    public function render()
    {
        $user = User::find($this->userId);

        return view('livewire.user.user-image', compact('user'));
    }
}
