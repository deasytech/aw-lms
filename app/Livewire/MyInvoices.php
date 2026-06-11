<?php

namespace App\Livewire;

use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class MyInvoices extends Component
{
    use WithPagination;

    public function getUser()
    {
        return Auth::user();
    }

    /**
     * Get user invoices
     *
     * @return LengthAwarePaginator<Invoice>
     */
    public function getInvoicesProperty(): LengthAwarePaginator
    {
        $user = $this->getUser();

        if (!$user) {
            return new LengthAwarePaginator([], 0, 10);
        }

        return Invoice::where('customer_email', $user->email)
            ->with('items')
            ->latest()
            ->paginate(10, pageName: 'invoices_page');
    }

    /**
     * Render the component
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        /** @var \Illuminate\View\View $view */
        $view = view('my-invoices');
        return $view->layout('components.layouts.app');
    }
}