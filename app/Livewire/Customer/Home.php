<?php

namespace App\Livewire\Customer;

use App\Models\Video;
use Livewire\Component;
use App\Models\Video_acces;
use App\Models\Video_request;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;

class Home extends Component
{
    #[Title('Customer Home - VAMS')]

    public $videos;

    public function mount()
    {
        $this->loadVideos();
    }

    public function loadVideos()
    {
        $this->videos = Video::latest()->get();
    }

    public function requestAccess($videoId)
    {
        $userId = Auth::id();

        // Hanya buat request baru jika akses sebelumnya habis / tidak ada
        $existingAccess = Video_acces::where('user_id', $userId)
            ->where('video_id', $videoId)
            ->where('end_time', '>', now())
            ->first();

        if ($existingAccess) {
            flash()
                ->option('position', 'top-right')
                ->option('timeout', 3000)
                ->warning('Akses video Anda masih aktif.');
            return;
        }

        Video_request::create([
            'user_id'  => $userId,
            'video_id' => $videoId,
        ]);

        flash()
            ->option('position', 'top-right')
            ->option('timeout', 3000)
            ->success('Permintaan akses video telah dikirimkan. Silakan tunggu persetujuan dari admin.');
    }

    public function render()
    {
        return view('livewire.customer.home')->layout('layouts.customer');
    }
}
