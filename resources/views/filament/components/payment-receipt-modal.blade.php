@php
    $thumbnailStyle = $thumbnailStyle ?? 'width: 48px; height: 48px; object-fit: cover; border-radius: 8px;';
@endphp

@if ($receiptUrl)
    <div x-data="{ receiptModalOpen: false }" x-on:click.stop class="inline-block">
        <button
            type="button"
            x-on:click.stop.prevent="receiptModalOpen = true"
            class="inline-flex cursor-pointer items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-white p-1 shadow-sm transition hover:opacity-80"
            title="View payment receipt"
        >
            <img src="{{ $receiptUrl }}" alt="Payment Receipt" style="{{ $thumbnailStyle }}">
        </button>

        <div
            x-cloak
            x-show="receiptModalOpen"
            x-on:keydown.escape.window="receiptModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="receiptModalOpen"
                x-transition.opacity
                class="absolute inset-0"
                style="background: rgba(17, 24, 39, 0.75);"
                x-on:click.stop="receiptModalOpen = false"
            ></div>

            <div
                x-show="receiptModalOpen"
                x-transition
                x-on:click.stop
                class="relative w-full max-w-5xl rounded-xl bg-white p-4 shadow-xl"
            >
                <div class="mb-3 flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-900">Payment Receipt</h2>
                    <button
                        type="button"
                        x-on:click.stop.prevent="receiptModalOpen = false"
                        class="rounded-lg px-3 py-1 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-900"
                    >
                        Close
                    </button>
                </div>

                <div class="flex justify-center overflow-auto rounded-lg bg-gray-50 p-3">
                    <img
                        src="{{ $receiptUrl }}"
                        alt="Payment Receipt"
                        style="max-width: 100%; max-height: 80vh; object-fit: contain;"
                    >
                </div>
            </div>
        </div>
    </div>
@else
    <span class="text-sm text-gray-500">No receipt uploaded</span>
@endif
