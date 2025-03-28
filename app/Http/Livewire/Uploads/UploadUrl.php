<?php

namespace App\Http\Livewire\Uploads;

use App\Enums\ClientPaymentStatus;
use App\Models\Borrower;
use App\Models\Comment;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class UploadUrl extends Component
{
    use LivewireAlert;

    public $model;
    public ?string $uploadCarePublicKey;
    public $fileId, $fileType;
    public $sourceId, $sourceClass;
    public $parentLivewireComponent, $parentListener;
    public $buttonLabel, $headerTitle;

    public function uploadFileInfo(array $fileInfo)
    {
        switch (get_class($this->model)) {
            case SubscriptionPayment::class:
                $this->model->proof_of_payment = Arr::get($fileInfo, 'cdnUrl');
                $this->model->payment_date = Carbon::parse(now())->format('Y-m-d');
                $this->model->payment_status = ClientPaymentStatus::FOR_APPROVAL;
                $this->model->user_id = auth()->user()->id;
                break;
            case Borrower::class:
                $comment = new Comment();
                $comment->comment = Arr::get($fileInfo, 'cdnUrl');
                $comment->commentable_type = get_class($this->model);
                $comment->commentable_id = $this->model->id;
                $comment->user_id = auth()->user()->id;
                $comment->save();
                break;
        }

        $this->model->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The file was successfully uploaded.',
        ]);

        if ($this->parentLivewireComponent && $this->parentListener) {
            $this->emitTo($this->parentLivewireComponent, $this->parentListener);
        } else {
            $this->emitUp('refresh');
        }
    }

    public function mount($model, ?string $parentLivewireComponent = null, ?string $parentListener = null, ?string $buttonLabel = null)
    {
        $this->model = $model;
        $this->uploadCarePublicKey = env('UPLOAD_CARE_PUBLIC_KEY');
        $this->sourceId = $model->id;
        $this->sourceClass = get_class($model);
        $this->parentLivewireComponent = $parentLivewireComponent;
        $this->parentListener = $parentListener;
        $this->headerTitle = 'Upload ' . Str::headline(class_basename(get_class($this->model))) . ' File';
        $this->buttonLabel = $buttonLabel ?? 'Choose a file';
    }

    public function render()
    {
        return view('livewire.uploads.upload-url');
    }
}
