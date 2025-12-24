<?php

namespace App\Livewire\Admin;

use App\Models\Video;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Storage;

class VideosAdmin extends Component
{
    use WithFileUploads, WithPagination;

    #[Title('Admin Videos - VAMS')]

    protected $paginationTheme = 'tailwind';

    public $title, $description, $video_file;
    public $videoId;
    public $oldVideo;
    public $isEdit = false;

    public $deleteId = null;

    public $search = '';

    protected $rules = [
        'title'      => 'required|string|max:255',
        'video_file' => 'nullable|mimes:mp4,mkv|max:51200',
    ];

    // Reset pagination saat search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /* ================= CREATE & UPDATE ================= */
    public function save()
    {
        $this->validate();

        // EDIT
        if ($this->videoId) {
            $video = Video::findOrFail($this->videoId);

            if ($this->video_file) {
                if ($video->video_path && Storage::disk('private')->exists($video->video_path)) {
                    Storage::disk('private')->delete($video->video_path);
                }

                $video->video_path = $this->video_file->store('videos', 'private');
            }

            $video->update([
                'title'       => $this->title,
                'description' => $this->description,
            ]);
        }
        // CREATE
        else {
            Video::create([
                'title'       => $this->title,
                'description' => $this->description,
                'video_path'  => $this->video_file
                    ? $this->video_file->store('videos', 'private')
                    : null,
            ]);
        }

        $this->resetForm();
    }

    /* ================= EDIT ================= */
    public function edit($id)
    {
        $video = Video::findOrFail($id);

        $this->videoId     = $video->id;
        $this->title       = $video->title;
        $this->description = $video->description;
        $this->oldVideo    = $video->video_path;

        $this->reset('video_file');
        $this->isEdit = true;
    }

    /* ================= DELETE ================= */
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function deleteConfirmed()
    {
        $video = Video::findOrFail($this->deleteId);

        if ($video->video_path && Storage::disk('private')->exists($video->video_path)) {
            Storage::disk('private')->delete($video->video_path);
        }

        $video->delete();

        if ($this->videoId === $this->deleteId) {
            $this->resetForm();
        }

        $this->deleteId = null;
    }

    /* ================= RESET ================= */
    public function resetForm()
    {
        $this->reset(['title', 'description', 'video_file', 'videoId', 'isEdit', 'oldVideo']);
    }

    /* ================= RENDER ================= */
    public function render()
    {
        $videos = Video::query()
            ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%")
                ->orWhere('description', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(6);

        return view('livewire.admin.videos-admin', [
            'videos' => $videos,
        ])->layout('layouts.admin');
    }
}
