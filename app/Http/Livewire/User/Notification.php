<?php

namespace App\Http\Livewire\User;

use App\Enums\NotificationType;
use App\Models\ReceiveNotification;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Notification extends Component
{
    use LivewireAlert;

    public $user;
    public $notificationType;
    public $lowStock;
    public $expiration;

    public function mount($userId)
    {
        $this->user = User::find($userId);
        $this->lowStock = $this->user->receiveNotifications()->where('type', NotificationType::LOW_STOCK)->exists();
        $this->expiration = $this->user->receiveNotifications()->where('type', NotificationType::EXPIRATION)->exists();
    }

    public function updatedLowStock()
    {
        $type = NotificationType::LOW_STOCK();
        if ($this->user->receiveNotifications()->where('type', $type)->doesntExist()) {
            $notification = new ReceiveNotification();
            $notification->user_id = $this->user->id;
            $notification->type = $type;
            $notification->save();
            
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The low stock notification is turned on.',
            ]);
        } else {
            if ($notification = ReceiveNotification::where('type', $type)->where('user_id', $this->user->id)->first()) {
                $notification->delete();
                
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The low stock notification is turned off.',
                ]);
            }
        }
    }

    public function updatedExpiration()
    {
        $type = NotificationType::EXPIRATION();
        if ($this->user->receiveNotifications()->where('type', $type)->doesntExist()) {
            $notification = new ReceiveNotification();
            $notification->user_id = $this->user->id;
            $notification->type = $type;
            $notification->save();
            
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The expiration notification is turned on.',
            ]);
        } else {
            if ($notification = ReceiveNotification::where('type', $type)->where('user_id', $this->user->id)->first()) {
                $notification->delete();
                
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The expiration notification is turned off.',
                ]);
            }
        }
    }

    public function render()
    {
        return view('livewire.user.notification');
    }
}
