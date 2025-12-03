<?php

use Livewire\Volt\Component;
use App\Models\Subscription;

new class extends Component {
    public Subscription $subscription;

    public function mount(Subscription $subscription)
    {
        $this->subscription = $subscription;
    }
}; ?>


<section class="bg-background p-5 space-y-5">
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Subscription Details</h1>
            <p class="italic">Full subscription information for admin</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">ID: #{{ $subscription->id }}</span>
        </div>
    </div>

    <div class="space-y-5">
        <!-- User Info -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 text-primary">User Information</h3>
            <div class="space-y-1">
                <div class="flex justify-between">
                    <span class="font-medium">Name:</span>
                    <span>{{ $subscription->user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Email:</span>
                    <span>{{ $subscription->user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">User ID:</span>
                    <span>{{ $subscription->user->id }}</span>
                </div>
            </div>
        </div>

        <!-- Package Info -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 text-primary">Package Information</h3>
            <div class="space-y-1">
                <div class="flex justify-between">
                    <span class="font-medium">Package Name:</span>
                    <span>{{ $subscription->package->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Price:</span>
                    <span>{{ $subscription->price }} {{ $subscription->package->currency ?? 'USD' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Billing Interval:</span>
                    <span>{{ ucfirst($subscription->billing_interval) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 text-primary">Payment Details</h3>
            <div class="space-y-1">
                <div class="flex justify-between">
                    <span class="font-medium">Payment Method:</span>
                    <span>{{ $subscription->payment_method ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Transaction ID:</span>
                    <span>{{ $subscription->payment_id ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Status:</span>
                    <span class="capitalize">{{ $subscription->status }}</span>
                </div>
            </div>
        </div>

        <!-- Invoice Data -->
        @if ($subscription->invoice_data)
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="mb-3.5 h6 text-primary border-b-0.25 pb-2.5">Invoice Details</h3>
                <table class="w-full text-sm table-auto border-collapse">
                    <tbody>
                        @foreach ($subscription->invoice_data as $key => $value)
                            <tr class="border-b-0.25 last:border-b-0">
                                <td class="py-2.5 font-medium">{{ ucfirst(str_replace('_', ' ', $key)) }}</td>
                                <td class="py-2.5">
                                    @if (is_array($value))
                                        <details class="cursor-pointer">
                                            <summary class="opacity-75">View Details</summary>
                                            <pre class="p-2 bg-gray-100 text-xs overflow-x-auto">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                        </details>
                                    @else
                                        <span class="">{{ $value }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif



        <!-- Notes -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 text-primary">Admin Notes</h3>
            <p>{{ $subscription->notes ?? 'No notes provided.' }}</p>
        </div>

        <!-- Subscription Dates -->
        <div class="p-5 space-y-1 rounded-xs border-0.25 grid grid-cols-2 gap-2">
            <div class="flex justify-between">
                <span class="font-medium">Started At:</span>
                <span>{{ $subscription->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Last Updated:</span>
                <span>{{ $subscription->updated_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>
</section>
