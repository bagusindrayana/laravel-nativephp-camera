<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;

class CameraExample extends Component
{
    public $message;

    public function takePhoto()
    {
        // Triggers the native client to capture a photo
        Camera::getPhoto();
        $this->message = 'Requested photo capture.';
    }

    public function recordVideo($maxDuration = null)
    {
        $options = [];
        if ($maxDuration) {
            $options['maxDuration'] = (int) $maxDuration;
        }
        Camera::recordVideo($options);
        $this->message = 'Requested video recording.';
    }

    public function pickImages($multiple = false)
    {
        Camera::pickImages('images', (bool) $multiple);
        $this->message = 'Requested gallery picker.';
    }

    public function render()
    {
        return view('livewire.camera-example');
    }
}
