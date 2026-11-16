<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">My Invoices</h1>
            <p class="text-neutral-500 dark:text-neutral-400">View and manage your course invoices</p>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
    @endif

    <!-- Invoices Table -->
    <div class="rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800">
        <div class="p-4">
            @if ($this->invoices->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-800">
                            <tr>
                                <th class="px-4 py-3 font-medium text-neutral-500">Invoice #</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Date</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Amount</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Status</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Due Date</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Receipt</th>
                                <th class="px-4 py-3 font-medium text-neutral-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 dark:divide-neutral-700">
                            @foreach ($this->invoices as $invoice)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-neutral-900 dark:text-white">
                                        {{ $invoice->invoice_number }}</td>
                                    <td class="px-4 py-3 text-neutral-600 dark:text-neutral-400">
                                        {{ $invoice->invoice_date->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 font-semibold text-neutral-900 dark:text-white">
                                        {{ $invoice->formatted_total_amount }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $statusColors = [
                                                'paid' =>
                                                    'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                                'sent' =>
                                                    'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                                'draft' =>
                                                    'bg-neutral-100 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-400',
                                                'overdue' =>
                                                    'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                                'cancelled' =>
                                                    'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                            ];
                                        @endphp
                                        <span
                                            class="rounded-full px-2 py-1 text-xs font-medium {{ $statusColors[$invoice->status] ?? 'bg-neutral-100 text-neutral-700' }}">{{ $invoice->status }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($invoice->isOverdue())
                                            <span class="text-red-600">{{ $invoice->due_date->format('M d, Y') }}</span>
                                        @else
                                            <span
                                                class="text-neutral-600 dark:text-neutral-400">{{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($invoice->receipt_path)
                                            <a href="{{ route('course.invoice.receipt.show', $invoice->invoice_number) }}"
                                                target="_blank" class="text-xs font-medium text-blue-600 hover:underline">
                                                View receipt
                                            </a>
                                            <div class="text-xs text-neutral-500">
                                                {{ $invoice->status === 'paid' ? 'Verified' : 'Pending verification' }}
                                                &middot; {{ $invoice->receipt_uploaded_at?->format('M d, Y') }}
                                            </div>
                                        @endif
                                        @if ($invoice->status !== 'paid' && $invoice->user_id)
                                            <form method="POST"
                                                action="{{ route('course.invoice.receipt.upload', $invoice->invoice_number) }}"
                                                enctype="multipart/form-data" class="mt-1 flex items-center gap-2">
                                                @csrf
                                                <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" required
                                                    class="w-44 text-xs">
                                                <button type="submit"
                                                    class="rounded-lg border border-neutral-200 px-2 py-1 text-xs font-medium hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
                                                    {{ $invoice->receipt_path ? 'Replace' : 'Upload' }}
                                                </button>
                                            </form>
                                        @elseif (!$invoice->receipt_path)
                                            <span class="text-xs text-neutral-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('course.invoice.show', $invoice->invoice_number) }}"
                                                target="_blank"
                                                class="rounded-lg border border-neutral-200 px-3 py-1.5 text-xs font-medium hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
                                                View
                                            </a>
                                            @if ($invoice->status !== 'paid' && $invoice->course_id)
                                                <a href="{{ route('course.invoice.payment-options', ['invoiceNumber' => $invoice->invoice_number]) }}"
                                                    class="rounded-lg bg-[#ffbb10] px-3 py-1.5 text-xs font-medium text-[#525155] hover:bg-[#ffbb10]/90">
                                                    Pay Now
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $this->invoices->links() }}
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="rounded-full bg-neutral-100 p-4 dark:bg-neutral-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h4 class="mt-4 text-lg font-medium text-neutral-900 dark:text-white">No invoices found</h4>
                    <p class="mt-1 text-neutral-500">You don't have any invoices yet</p>
                    <a href="{{ route('courses.index') }}"
                        class="mt-4 rounded-lg bg-[#ffbb10] px-6 py-2.5 text-sm font-medium text-[#525155] hover:bg-[#ffbb10]/90 transition">
                        Browse Courses
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
