<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Camera\VideoRecorded;

class CameraVideo extends Component
{
    public $message = '';
    public $duration = 30;
    public $videoPath = '';
    public $captureId = '';

    public function recordVideo()
    {
        try {
            $capture = Camera::recordVideo($this->duration ?: null);
            $this->captureId = $capture->getId();
            $capture->remember()->start();
            $this->message = 'Opening camera for video recording...';
        } catch (\Exception $e) {
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    #[OnNative(VideoRecorded::class)]
    public function handleVideoRecorded(string $path)
    {
        $this->videoPath = $path;
        $this->message = 'Video recorded successfully! Path: ' . $path;
    }

    public function render()
    {
        return view('livewire.camera-video');
    }
}
