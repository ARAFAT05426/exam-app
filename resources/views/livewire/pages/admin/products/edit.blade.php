<section>
    <form wire:submit.prevent="update" enctype="multipart/form-data">
        <x-common.widget class="bg-light py-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Product Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="product_category_id" label="Category" model="product_category_id"
                    :value="$product_category_id" :options="App\Models\ProductCategory::active()
                        ->orderBy('name')
                        ->get()
                        ->map(fn($cat) => ['value' => $cat->id, 'label' => $cat->name])
                        ->toArray()" :required="true" :error="$errors->first('product_category_id')" />

                <x-fields.select-field name="product_brand_id" label="Brand" model="product_brand_id" :value="$product_brand_id"
                    :options="collect(App\Models\ProductBrand::active()->ordered()->get())
                        ->map(function ($brand) {
                            return [
                                'value' => $brand->id,
                                'label' => $brand->name,
                            ];
                        })
                        ->toArray()" placeholder="Select Brand (Optional)" :error="$errors->first('product_brand_id')" change="loadSeries" />

                @if (!empty($available_series))
                    <x-fields.select-field name="series" label="Series" model="series" :value="$series"
                        :options="collect($available_series)
                            ->map(
                                fn($s) => [
                                    'value' => Str::of($s)->lower()->replace(' ', ''), // lowercase + no spaces
                                    'label' => $s, // keep original label
                                ],
                            )
                            ->toArray()" placeholder="Select Series" :error="$errors->first('series')" />
                @else
                    <x-fields.text-field name="series" label="Series" wire:model.live="series" :value="$series"
                        placeholder="Enter series (optional)" :error="$errors->first('series')" />
                @endif

                <x-fields.text-field name="name" label="Product Name" model="name" :required="true"
                    :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true"
                    :error="$errors->first('slug')" />

                <x-fields.text-field name="sku" label="SKU" model="sku" :error="$errors->first('sku')" />


                <x-fields.upload-field name="image" label="Product Image" model="image" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :error="$errors->first('image')" />

                <x-fields.upload-field name="gallery_images" label="Gallery Images" model="gallery_images"
                    :maxSize="2 * 1024 * 1024" :multiple="true" accept="image/*" :error="$errors->first('gallery_images.*')" />

                @if ($existing_image)
                    <img src="{{ Storage::url($existing_image) }}" class="mt-1.5 w-auto h-40" alt="Site Logo">
                @endif

                @if (count($existing_gallery_images))
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($existing_gallery_images as $index => $image)
                            <div class="mt-1.5 relative group h-fit border-0.25">
                                <img src="{{ Storage::disk('public')->url($image) }}"
                                    class="w-auto h-20 object-cover rounded-xs">
                                <button type="button" wire:click="removeGallery({{ $index }})"
                                    class="absolute -top-1 -right-1 p-1.5 bg-red-500 text-white rounded-sm opacity-0 group-hover:opacity-100 transition-all">
                                    <x-icons.trash class="size-2.5" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

                <x-fields.textarea-field name="short_description" label="Short Description" model="short_description"
                    rows="4" class="col-span-1 md:col-span-2" :error="$errors->first('short_description')" />

                <x-fields.rich-field name="description" label="Description" model="description" rows="4"
                    class="col-span-1 md:col-span-2" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        <!-- Rest of the form sections remain the same as create.blade.php -->
        <!-- Pricing & Inventory -->
        <x-common.widget class="bg-light py-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Pricing & Inventory</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.numeric-field name="price" label="Price" step="0.01" model="price" :required="true"
                    :error="$errors->first('price')" />

                <x-fields.numeric-field name="discount" label="Discount" step="0.01" model="discount"
                    :required="true" :error="$errors->first('discount')" />

                <x-fields.select-field name="discount_type" label="Discount Type" model="discount_type"
                    :value="$discount_type" :options="[['value' => 'flat', 'label' => 'Flat'], ['value' => 'percent', 'label' => 'Percent']]" :required="true" :error="$errors->first('discount_type')" />

                <x-fields.numeric-field name="stock" label="Stock Quantity" model="stock" :required="true"
                    :error="$errors->first('stock')" />

                <x-fields.select-field name="status" label="Status" model="status" :value="$status"
                    :options="[
                        ['value' => 'active', 'label' => 'Active'],
                        ['value' => 'draft', 'label' => 'Draft'],
                        ['value' => 'out_of_stock', 'label' => 'Out of Stock'],
                    ]" :required="true" :error="$errors->first('status')" />

                <x-fields.select-field name="highlight" label="Highlight" model="highlight" :value="$highlight"
                    :options="[
                        ['value' => 'featured', 'label' => 'Featured'],
                        ['value' => 'new', 'label' => 'New'],
                        ['value' => 'bestseller', 'label' => 'Bestseller'],
                    ]" :required="true" :error="$errors->first('highlight')" />
            </div>
        </x-common.widget>

        <!-- Dimensions -->
        <x-common.widget class="bg-light py-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Dimensions (optional)</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.numeric-field name="weight" label="Weight (kg)" step="0.01" model="weight"
                    :error="$errors->first('weight')" />

                <x-fields.numeric-field name="length" label="Length (cm)" step="0.01" model="length"
                    :error="$errors->first('length')" />

                <x-fields.numeric-field name="width" label="Width (cm)" step="0.01" model="width"
                    :error="$errors->first('width')" />

                <x-fields.numeric-field name="height" label="Height (cm)" step="0.01" model="height"
                    :error="$errors->first('height')" />
            </div>
        </x-common.widget>

        <!-- Product Attributes -->
        <x-common.widget class="bg-light py-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Product Attributes</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <div class="col-span-2 space-y-2.5">
                    @forelse ($product_attributes ?? [] as $index => $attribute)
                        <div class="flex flex-wrap md:flex-nowrap gap-2.5 items-end">
                            <x-fields.text-field class="w-full" label="#{{ (int) $index + 1 }} Attribute Name"
                                name="product_attributes.{{ $index }}.name"
                                model="product_attributes.{{ $index }}.name" :error="$errors->first('product_attributes.' . $index . '.name')" />

                            <x-fields.text-field class="w-full" label="#{{ (int) $index + 1 }} Attribute Value"
                                placeholder="Use comma (,) to separate multiple values"
                                name="product_attributes.{{ $index }}.value"
                                model="product_attributes.{{ $index }}.value" :error="$errors->first('product_attributes.' . $index . '.value')" />
                            <button type="button" wire:click="removeAttribute({{ $index }})"
                                class="btn-danger px-3.5 py-3" title="Remove Attribute">
                                <x-icons.trash class="size-4" />
                            </button>
                        </div>
                    @empty
                        <div class="min-h-20 flex-center des italic">
                            No attributes added yet.
                        </div>
                    @endforelse

                    <div>
                        <button type="button" wire:click="addAttribute"
                            class="w-full flex justify-center items-center gap-2 btn-outline py-2">
                            <svg class="size-4 -mt-0.5" viewBox="0 0 24 24" fill="none">
                                <path d="M4 12H20M12 4V20" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>Add Attribute</span>
                        </button>
                    </div>
                </div>
            </div>
        </x-common.widget>

        <!-- SEO -->
        <x-common.widget class="bg-light py-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">SEO</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="col-span-1 md:col-span-2" name="meta_title" label="Meta Title"
                    model="meta_title" :error="$errors->first('meta_title')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords"
                    rows="3" :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Product
        </button>
    </form>
</section>
