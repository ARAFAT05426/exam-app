<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use App\Models\Review;

new class extends Component {
    public $product;
    public string $activeTab = 'reviews';

    // Review form properties
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public int $rating = 5;
    public string $comment = '';

    public function mount($product)
    {
        $this->product = $product;

        if (auth()->check()) {
            $this->first_name = auth()->user()->first_name ?? '';
            $this->last_name = auth()->user()->last_name ?? '';
            $this->email = auth()->user()->email ?? '';
        }
    }

    public function tabs(): array
    {
        return [
            'description' => [
                'label' => 'Description',
                'visible' => true,
            ],
            'specifications' => [
                'label' => 'Specifications',
                'visible' => true,
            ],
            'dimensions' => [
                'label' => 'Dimensions',
                'visible' => !empty($this->getAttributes()),
            ],
            'reviews' => [
                'label' => 'Reviews (' . $this->getReviewsCount() . ')',
                'visible' => true,
            ],
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function getAttributes(): Collection
    {
        $attributes = $this->product->attributes ? (is_string($this->product->attributes) ? json_decode($this->product->attributes, true) : $this->product->attributes) : [];
        return collect($attributes);
    }

    public function getReviews()
    {
        return Review::where('product_id', $this->product->id)->where('status', 'approved')->with('user')->latest()->get();
    }

    public function getReviewsCount(): int
    {
        return Review::where('product_id', $this->product->id)->where('status', 'approved')->count();
    }

    public function getAverageRating(): float
    {
        return Review::where('product_id', $this->product->id)->where('status', 'approved')->avg('rating') ?: 0;
    }

    public function getRatingDistribution(): array
    {
        $distribution = [];
        $totalReviews = $this->getReviewsCount();

        for ($i = 5; $i >= 1; $i--) {
            $count = Review::where('product_id', $this->product->id)->where('status', 'approved')->where('rating', $i)->count();
            $distribution[$i] = [
                'count' => $count,
                'percentage' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        return $distribution;
    }

    public function submitReview(): void
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        $existingReview = Review::where('product_id', $this->product->id)
            ->where(function ($query) {
                if (auth()->check()) {
                    $query->where('user_id', auth()->id());
                } else {
                    $query->where('email', $this->email);
                }
            })
            ->first();

        if ($existingReview) {
            session()->flash('error', 'You have already reviewed this product.');
            return;
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $this->product->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'status' => 'pending',
            'ip_address' => request()->ip(),
        ]);

        $this->reset(['comment']);
        $this->rating = 5;

        session()->flash('success', 'Thank you! Your review has been submitted and is pending approval.');
    }

    public function setRating(int $rating): void
    {
        $this->rating = $rating;
    }
}; ?>

<div class="">
    <!-- Tab Navigation -->
    <div class="border-b-0.25">
        <nav class="flex gap-5">
            @foreach ($this->tabs() as $tabKey => $tab)
                @if ($tab['visible'])
                    <button wire:click="setTab('{{ $tabKey }}')"
                        class="h7 font-playfair py-1.5 border-b-2 transition-all {{ $activeTab === $tabKey ? 'font-semibold text-primary border-primary' : 'border-transparent' }}">
                        {{ $tab['label'] }}
                    </button>
                @endif
            @endforeach
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="py-3.5">
        @if ($activeTab === 'description')
            <div class="prose max-w-none">
                <p class="des leading-relaxed">
                    {!! $product->description ?: $product->short_description ?: 'No description available.' !!}
                </p>
            </div>
        @endif

        @if ($activeTab === 'specifications')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($this->getAttributes() as $key => $value)
                    <div class="flex justify-between py-1.5 border-b-0.25">
                        <span class="font-medium capitalize">{{ str_replace('_', ' ', $key) }}</span>
                        <span class="des">{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($activeTab === 'dimensions' && !empty($this->getAttributes()))
            @if ($product->weight || $product->length || $product->width || $product->height)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @if ($product->weight)
                        <div class="flex justify-between py-1.5 border-b-0.25">
                            <span class="font-medium">Weight</span>
                            <span class="des">{{ $product->weight }} kg</span>
                        </div>
                    @endif

                    @if ($product->length)
                        <div class="flex justify-between py-1.5 border-b-0.25">
                            <span class="font-medium">Length</span>
                            <span class="des">{{ $product->length }} cm</span>
                        </div>
                    @endif

                    @if ($product->width)
                        <div class="flex justify-between py-1.5 border-b-0.25">
                            <span class="font-medium">Width</span>
                            <span class="des">{{ $product->width }} cm</span>
                        </div>
                    @endif

                    @if ($product->height)
                        <div class="flex justify-between py-1.5 border-b-0.25">
                            <span class="font-medium">Height</span>
                            <span class="des">{{ $product->height }} cm</span>
                        </div>
                    @endif
                </div>
            @endif
        @endif

        @if ($activeTab === 'reviews')
            <div class="space-y-5">
                <!-- Reviews Summary -->
                @if ($this->getReviewsCount() > 0)
                    <div class="p-5 md:p-8 border-0.25 rounded-xs">
                        <div class="flex flex-col md:flex-row md:items-center gap-3.5 mb-3.5">
                            <div class="min-w-52 text-center space-y-1.5">
                                <div class="h2 font-playfair text-primary">
                                    {{ number_format($this->getAverageRating(), 1) }}</div>

                                <div class="des italic">{{ $this->getReviewsCount() }} reviews</div>
                            </div>

                            <div class="flex-1 space-y-0.5">
                                @foreach ($this->getRatingDistribution() as $rating => $data)
                                    <div class="flex items-center gap-2.5">
                                        <svg class="size-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <div class="flex-1 bg-gray-200 rounded-xs h-3.5">
                                            <div class="bg-yellow-400 h-3.5 rounded-xs"
                                                style="width: {{ $data['percentage'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Review Form -->
                <form wire:submit="submitReview" class="p-5 md:p-8 space-y-3.5 border-0.25 rounded-xs">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <x-fields.text-field label="First Name" model="first_name" required
                            error="{{ $errors->first('first_name') }}" />

                        <x-fields.text-field label="Last Name" model="last_name" required
                            error="{{ $errors->first('last_name') }}" />

                        <x-fields.text-field label="Email" model="email" type="email" required
                            error="{{ $errors->first('email') }}" />

                        <div class="space-y-2.5">
                            <label class="block font-medium tracking-wide text-sm lg:text-base">Rating <span
                                    class="text-red-500">*</span></label>
                            <div class="flex items-center gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" wire:click="setRating({{ $i }})"
                                        class="h5 {{ $i <= $rating ? 'text-yellow-500' : 'text-gray-400' }} hover:text-yellow-500 transition-all">
                                        ★
                                    </button>
                                @endfor
                                <span class="ml-2.5 des">({{ $rating }}
                                    star{{ $rating !== 1 ? 's' : '' }})</span>
                            </div>
                            @error('rating')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <x-fields.textarea-field label="Comment" model="comment" required
                        placeholder="Share your thoughts about this product..." error="{{ $errors->first('comment') }}"
                        rows="4" />

                    <button type="submit"
                        class="w-full py-2.5 btn-primary rounded-xs hover:bg-primary/90 transition-all">
                        Submit Review
                    </button>
                </form>

                @foreach (['success', 'error', 'info', 'warning'] as $msg)
                    @if (session()->has($msg))
                        <x-common.flash-message :type="$msg" :message="session($msg)" />
                    @endif
                @endforeach

                <!-- Reviews List -->
                @if ($this->getReviewsCount() > 0)
                    <div class="space-y-5">
                        <h3 class="h5">Customer Reviews</h3>

                        @foreach ($this->getReviews() as $review)
                            <div class="p-5 border-0.25 ">
                                <div class="flex  gap-3.5">
                                    <div class="flex-shrink-0">
                                        <div class="p-3.5 h4 bg-primary/25 text-primary font-semibold">
                                            {{ strtoupper(substr($review->first_name, 0, 1)) }}{{ strtoupper(substr($review->last_name, 0, 1)) }}
                                        </div>
                                    </div>

                                    <div class="flex-1">
                                        <div class="flex-between">
                                            <h4 class="h7">
                                                {{ $review->first_name }} {{ $review->last_name }}
                                                <span
                                                    class="text-sm opacity-75">({{ $review->created_at->format('M j, Y') }})</span>
                                            </h4>
                                            <div class="flex items-center">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <svg class="size-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="des italic leading-relaxed">{{ $review->comment }}</p>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 des text-center italic">
                        <p>No reviews yet. Be the first to review this product!</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
