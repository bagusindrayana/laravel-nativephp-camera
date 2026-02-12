<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Camera\PhotoTaken;

class CameraPhoto extends Component
{
    public $message = '';
    public $photoPath = '';
    public $captureId = '';

    public function takePhoto()
    {
        try {
            $capture = Camera::getPhoto();
            $this->captureId = $capture->getId();
            $capture->remember()->start();
            $this->message = 'Opening camera...';
        } catch (\Exception $e) {
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    #[OnNative(PhotoTaken::class)]
    public function handlePhotoTaken(string $path)
    {
        $this->photoPath = $path;
        $this->message = 'Photo captured successfully! Path: ' . $path;
    }

    public function render()
    {
        return view('livewire.camera-photo');
    }
}
