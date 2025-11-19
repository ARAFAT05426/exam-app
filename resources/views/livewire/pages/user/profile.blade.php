<?php
use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

new class extends Component {
    public $user;

    // Profile fields
    public $name;
    public $email;
    public $phone;
    public $address;
    public $city;
    public $state;
    public $postal_code;
    public $country;
    public $password;
    public $password_confirmation;

    // Recent orders
    public $recentOrders = [];

    public function mount()
    {
        $this->user = auth()->user();

        // Initialize fields
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone = $this->user->phone;
        $this->address = $this->user->address;
        $this->city = $this->user->city;
        $this->state = $this->user->state;
        $this->postal_code = $this->user->postal_code;
        $this->country = $this->user->country;

        // Load recent 5 orders
        $orders = Order::where('user_id', $this->user->id)->latest()->take(5)->get();

        $this->recentOrders = $orders
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'total' => $order->total,
                    'status' => $order->status,
                    'date' => $order->created_at->format('d M, Y'),
                ];
            })
            ->toArray();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'password' => 'nullable|string|min:6|confirmed',
        ];
    }

    public function save()
    {
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
            'password' => $this->password ? Hash::make($this->password) : $this->user->password,
        ]);

        session()->flash('success', 'Profile updated successfully!');
    }
};
?>
<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach
    <form wire:submit.prevent="save" enctype="multipart/form-data">
        {{-- Personal Info --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5 border-0.25">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Personal Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Full Name" model="name" :required="true" :error="$errors->first('name')" />
                <x-fields.text-field name="email" label="Email" model="email" :required="true" :error="$errors->first('email')" />
                <x-fields.text-field name="phone" label="Phone" model="phone" :error="$errors->first('phone')" />
                <x-fields.text-field name="city" label="City" model="city" :error="$errors->first('city')" />
                <x-fields.text-field name="state" label="State" model="state" :error="$errors->first('state')" />
                <x-fields.text-field name="postal_code" label="Postal Code" model="postal_code" :error="$errors->first('postal_code')" />
                <x-fields.text-field name="country" label="Country" model="country" :error="$errors->first('country')" />
                <x-fields.textarea-field class="md:col-span-2" name="address" label="Address" model="address"
                    rows="3" :error="$errors->first('address')" />
            </div>
        </x-common.widget>

        {{-- Change Password --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5 border-0.25">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Change Password</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.password-field type="password" name="password" label="New Password" model="password"
                    :error="$errors->first('password')" />
                <x-fields.password-field type="password" name="password_confirmation" label="Confirm Password"
                    model="password_confirmation" :error="$errors->first('password_confirmation')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Save Profile
        </button>
    </form>

</section>
