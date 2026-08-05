<?php

namespace App\Livewire\Admin;

use App\Models\BannerSlide;
use App\Traits\HandlesFileUploads;
use Livewire\Component;
use Livewire\WithFileUploads;

class BannerManager extends Component
{
    use WithFileUploads, HandlesFileUploads;

    public $slides;
    public $image;
    public $heading = '';
    public $subtext = '';
    public $editId = null;
    public $deleteId = null;
    public $message = '';

    public function mount(): void
    {
        $this->loadSlides();
    }

    /**
     * Banner uploads must be close to the 1920x700 ratio the front-end CSS locks the
     * banner container to (aspect-ratio: 1920/700) — otherwise background-size:cover
     * would have to crop the sides or top/bottom of the image.
     */
    private function imageRules(): array
    {
        return [
            $this->editId ? 'nullable' : 'required',
            'image',
            'max:4096',
            'mimes:jpg,jpeg,png,webp',
            function ($attribute, $value, $fail) {
                if (! $value) {
                    return;
                }
                $size = @getimagesize($value->getRealPath());
                if (! $size) {
                    $fail('Could not read the image dimensions. Please try a different file.');
                    return;
                }
                [$width, $height] = $size;
                $targetRatio = 1920 / 700;
                $actualRatio = $width / $height;
                $tolerance   = 0.05;

                if (abs($actualRatio - $targetRatio) / $targetRatio > $tolerance) {
                    $fail("Image must be close to a 1920×700 (wide & short, ~2.74:1) aspect ratio. Your image is {$width}×{$height} (" . round($actualRatio, 2) . ":1) — please crop it and re-upload.");
                    return;
                }
                if ($width < 1200) {
                    $fail('Image is too small — please upload at least 1200px wide so the banner stays sharp.');
                }
            },
        ];
    }

    public function loadSlides(): void
    {
        $this->slides = BannerSlide::orderBy('sort_order')->orderBy('id')->get();
    }

    public function updatedImage(): void
    {
        $this->validate(['image' => $this->imageRules()]);
    }

    public function save(): void
    {
        $this->validate([
            'heading' => 'nullable|string|max:200',
            'subtext'  => 'nullable|string|max:500',
            'image'    => $this->imageRules(),
        ]);

        $dir = public_path('assets/images/banners');

        if ($this->editId) {
            $slide = BannerSlide::findOrFail($this->editId);
            $slide->heading = $this->heading ?: null;
            $slide->subtext  = $this->subtext ?: null;
            if ($this->image) {
                $this->deleteUpload($slide->image);
                $filename = 'banner_' . time() . '.' . $this->image->getClientOriginalExtension();
                $this->saveUpload($this->image, $dir, $filename);
                $slide->image = 'assets/images/banners/' . $filename;
            }
            $slide->save();
            $this->message = 'Slide updated.';
        } else {
            $filename = 'banner_' . time() . '.' . $this->image->getClientOriginalExtension();
            $this->saveUpload($this->image, $dir, $filename);
            BannerSlide::create([
                'image'      => 'assets/images/banners/' . $filename,
                'heading'    => $this->heading ?: null,
                'subtext'    => $this->subtext ?: null,
                'sort_order' => BannerSlide::max('sort_order') + 1,
                'active'     => true,
            ]);
            $this->message = 'Slide added.';
        }

        $this->reset(['image', 'heading', 'subtext', 'editId']);
        $this->loadSlides();
    }

    public function edit(int $id): void
    {
        $slide = BannerSlide::findOrFail($id);
        $this->editId  = $slide->id;
        $this->heading = $slide->heading ?? '';
        $this->subtext  = $slide->subtext ?? '';
        $this->image    = null;
        $this->message  = '';
    }

    public function cancelEdit(): void
    {
        $this->reset(['image', 'heading', 'subtext', 'editId', 'message']);
    }

    public function toggleActive(int $id): void
    {
        $slide = BannerSlide::findOrFail($id);
        $slide->active = !$slide->active;
        $slide->save();
        $this->loadSlides();
    }

    public function moveUp(int $id): void
    {
        $items = $this->slides;
        foreach ($items as $i => $item) {
            if ($item->id == $id && $i > 0) {
                $prev = $items[$i - 1];
                [$item->sort_order, $prev->sort_order] = [$prev->sort_order, $item->sort_order];
                $item->save();
                $prev->save();
                break;
            }
        }
        $this->loadSlides();
    }

    public function moveDown(int $id): void
    {
        $items = $this->slides;
        foreach ($items as $i => $item) {
            if ($item->id == $id && $i < count($items) - 1) {
                $next = $items[$i + 1];
                [$item->sort_order, $next->sort_order] = [$next->sort_order, $item->sort_order];
                $item->save();
                $next->save();
                break;
            }
        }
        $this->loadSlides();
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
    }

    public function delete(): void
    {
        $slide = BannerSlide::findOrFail($this->deleteId);
        $this->deleteUpload($slide->image);
        $slide->delete();
        $this->deleteId = null;
        $this->message  = 'Slide removed.';
        $this->loadSlides();
    }

    public function render()
    {
        return view('livewire.admin.banner-manager');
    }
}
