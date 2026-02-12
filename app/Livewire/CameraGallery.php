<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Camera;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Camera\ImagesPicked;

class CameraGallery extends Component
{
    public $message = '';
    public $selectedImages = [];
    public $captureId = '';

    public function pickImages($multiple = false)
    {
        try {
            $capture = Camera::pickImages($multiple);
            $this->captureId = $capture->getId();
            $capture->remember()->start();
            $this->message = 'Opening gallery...';
        } catch (\Exception $e) {
            $this->message = 'Error: ' . $e->getMessage();
        }
    }

    #[OnNative(ImagesPicked::class)]
    public function handleImagesPicked(array $paths)
    {
        $this->selectedImages = $paths;
        $count = count($this->selectedImages);
        $this->message = $count . ' image(s) selected successfully!';
    }

    public function render()
    {
        return view('livewire.camera-gallery');
    }
}
