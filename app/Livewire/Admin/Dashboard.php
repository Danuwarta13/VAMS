<?php

namespace App\Livewire\Admin;

use App\Models\Video_acces;
use App\Models\Video_request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

class Dashboard extends Component
{
    #[Title('Admin Dashboard')]

    public $requests;
    public $durations = [];

    public function mount()
    {
        $this->loadRequests();
    }

    public function loadRequests()
    {
        $this->requests = Video_request::with(['user', 'video'])
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    public function approve($requestId)
    {
        if (!isset($this->durations[$requestId])) {
            flash()->error('Durasi wajib diisi.');
            return;
        }

        $hours = (int) $this->durations[$requestId];

        if ($hours <= 0) {
            flash()->error('Durasi harus lebih dari 0 jam.');
            return;
        }

        $request = Video_request::where('id', $requestId)
            ->where('status', 'pending')
            ->firstOrFail();

        // Hapus akses lama jika ada
        Video_acces::where('user_id', $request->user_id)
            ->where('video_id', $request->video_id)
            ->delete();

        // Buat akses baru
        Video_acces::create([
            'user_id'     => $request->user_id,
            'video_id'    => $request->video_id,
            'start_time'  => now(),
            'end_time'    => now()->addSeconds($hours),
            'approved_by' => Auth::id(),
        ]);

        $request->update([
            'status' => 'approved',
        ]);

        unset($this->durations[$requestId]);
        $this->loadRequests();

        flash()->success("Akses diberikan selama {$hours} jam.");
    }


    public function render()
    {
        return view('livewire.admin.dashboard')->layout('layouts.admin');
    }
}
