<?php

namespace App\Livewire;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class MyCertificates extends Component
{
    use WithPagination;

    public $showCertificateModal = false;
    public $selectedCertificate = null;

    /**
     * Get the authenticated user
     *
     * @return User|null
     */
    public function getUser(): ?User
    {
        /** @var User|null */
        return Auth::user();
    }

    /**
     * Get user certificates
     *
     * @return LengthAwarePaginator<Certificate>
     */
    public function getCertificatesProperty(): LengthAwarePaginator
    {
        $user = $this->getUser();

        if (!$user) {
            return new LengthAwarePaginator([], 0, 9);
        }

        return $user
            ->certificates()
            ->with('course')
            ->latest()
            ->paginate(9, pageName: 'certificates_page');
    }

    public function viewCertificate($certificateId)
    {
        $this->selectedCertificate = Certificate::with(['course', 'user'])->findOrFail($certificateId);
        $this->showCertificateModal = true;
    }

    public function closeCertificateModal()
    {
        $this->showCertificateModal = false;
        $this->selectedCertificate = null;
    }

    public function downloadCertificate($certificateId)
    {
        $certificate = Certificate::with(['course', 'user'])->findOrFail($certificateId);

        // Generate PDF or redirect to download
        return redirect()->route('certificates.download', $certificate->certificate_code);
    }

    /**
     * Render the component
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var \Illuminate\View\View $view */
        $view = view('my-certificates');
        return $view->layout('components.layouts.app');
    }
}
