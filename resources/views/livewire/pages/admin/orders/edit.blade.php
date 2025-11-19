<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        {{-- Customer & Shipping Info --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Edit Order #{{ $order->id }}</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="user_id" label="Customer (Optional)" model="user_id" :value="$user_id"
                    :options="array_merge(
                        [['value' => '', 'label' => 'Guest Order']],
                        array_map(fn($user) => ['value' => $user['id'], 'label' => $user['name']], $users),
                    )" :error="$errors->first('user_id')" />

                <x-fields.text-field name="customer_name" label="Customer Name" model="customer_name" :required="true"
                    :error="$errors->first('customer_name')" />

                <x-fields.text-field name="customer_email" label="Email" model="customer_email" type="email"
                    :error="$errors->first('customer_email')" />

                <x-fields.text-field name="customer_phone" label="Phone" model="customer_phone" :error="$errors->first('customer_phone')" />

                <x-fields.text-field name="shipping_country" label="Country" model="shipping_country" :required="true"
                    :error="$errors->first('shipping_country')" />

                <x-fields.text-field name="shipping_city" label="City" model="shipping_city" :required="true"
                    :error="$errors->first('shipping_city')" />

                <x-fields.text-field name="shipping_state" label="State" model="shipping_state" :error="$errors->first('shipping_state')" />

                <x-fields.text-field name="shipping_postcode" label="Postal Code" model="shipping_postcode"
                    :error="$errors->first('shipping_postcode')" />

                <x-fields.text-field class="col-span-1 md:col-span-2" name="shipping_address" label="Shipping Address"
                    model="shipping_address" :required="true" :error="$errors->first('shipping_address')" />
            </div>
        </x-common.widget>

        {{-- Order Items --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Order Items</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <div class="col-span-2 space-y-2.5">
                    @forelse ($items as $index => $item)
                        <div class="flex flex-wrap md:flex-nowrap gap-2.5 items-end">
                            <div class="w-full">
                                <label class="font-medium tracking-wide text-base lg:text-lg">#{{ $index + 1 }}
                                    Product <span class="text-red-500">*</span></label>
                                <select wire:model="items.{{ $index }}.product_id"
                                    wire:change="selectProduct({{ $index }}, $event.target.value)"
                                    class="w-full px-3.5 py-2 border-0.25 rounded-xs focus:ring-0">
                                    <option value="">Custom Product</option>
                                    @foreach ($products as $product)
                                        <option class="capitalize" value="{{ $product['id'] }}">{{ $product['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('items.' . $index . '.product_id')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <x-fields.text-field class="w-full" label="#{{ $index + 1 }} Product Name"
                                name="items.{{ $index }}.name" model="items.{{ $index }}.name"
                                placeholder="Product Name" :required="true" :error="$errors->first('items.' . $index . '.name')" />

                            <x-fields.numeric-field class="w-full" label="#{{ $index + 1 }} Price"
                                name="items.{{ $index }}.price" model="items.{{ $index }}.price"
                                step="0.01" wire:model.live="items.{{ $index }}.price" placeholder="0.00"
                                :required="true" :error="$errors->first('items.' . $index . '.price')" />

                            <x-fields.numeric-field class="w-full" label="#{{ $index + 1 }} Quantity"
                                name="items.{{ $index }}.quantity" model="items.{{ $index }}.quantity"
                                wire:model.live="items.{{ $index }}.quantity" min="1" placeholder="1"
                                :required="true" :error="$errors->first('items.' . $index . '.quantity')" />

                            <button type="button" wire:click="removeItem({{ $index }})"
                                class="btn-danger px-3.5 py-3" title="Remove Item">
                                <x-icons.trash class="size-4" />
                            </button>
                        </div>
                    @empty
                        <div class="min-h-20 flex-center  italic">
                            No items found in this order.
                        </div>
                    @endforelse

                    <div>
                        <button type="button" wire:click="addItem"
                            class="w-full flex justify-center items-center gap-2 btn-outline py-2">
                            <svg class="size-4 -mt-0.5" viewBox="0 0 24 24" fill="none">
                                <path d="M4 12H20M12 4V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <span>Add Item</span>
                        </button>
                    </div>

                    @error('items')
                        <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </x-common.widget>

        {{-- Financial & Status --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Financial & Status</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="status" label="Order Status" model="status" :value="$status"
                    :options="[
                        ['value' => 'pending', 'label' => 'Pending'],
                        ['value' => 'processing', 'label' => 'Processing'],
                        ['value' => 'shipped', 'label' => 'Shipped'],
                        ['value' => 'delivered', 'label' => 'Delivered'],
                        ['value' => 'cancelled', 'label' => 'Cancelled'],
                    ]" :required="true" :error="$errors->first('status')" />

                <x-fields.select-field name="payment_status" label="Payment Status" model="payment_status"
                    :value="$payment_status" :options="[
                        ['value' => 'unpaid', 'label' => 'Unpaid'],
                        ['value' => 'paid', 'label' => 'Paid'],
                        ['value' => 'partial', 'label' => 'Partial'],
                        ['value' => 'refunded', 'label' => 'Refunded'],
                    ]" :required="true" :error="$errors->first('payment_status')" />

                <x-fields.text-field name="payment_method" label="Payment Method" model="payment_method"
                    :error="$errors->first('payment_method')" />

                <x-fields.text-field name="tracking_number" label="Tracking Number" model="tracking_number"
                    placeholder="Enter tracking number" :error="$errors->first('tracking_number')" />

                <x-fields.numeric-field name="subtotal" label="Subtotal" model="subtotal" step="0.01"
                    wire:model.live="subtotal" :error="$errors->first('subtotal')" />

                <x-fields.numeric-field name="discount" label="Discount" model="discount" step="0.01"
                    wire:model.live="discount" :error="$errors->first('discount')" />

                <x-fields.numeric-field name="shipping_cost" label="Shipping Cost" model="shipping_cost"
                    step="0.01" wire:model.live="shipping_cost" :error="$errors->first('shipping_cost')" />

                <x-fields.numeric-field name="tax" label="Tax" model="tax" step="0.01"
                    wire:model.live="tax" :error="$errors->first('tax')" />

                <x-fields.numeric-field class="md:col-span-2" name="total" label="Total" model="total"
                    step="0.01" wire:model.live="total" :error="$errors->first('total')" />

            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Order
        </button>
    </form>
</section>
