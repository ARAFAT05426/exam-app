<?php

use App\Models\SiteSetting;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\UploadedFile;

new class extends Component {
    use WithFileUploads;

    public SiteSetting $siteSetting;

    public string $site_name = '';
    public string $description = '';
    public string $email = '';
    public string $phone = '';
    public ?string $customer_care_phone = null;
    public ?string $hotline_number = null;
    public ?string $whatsapp_number = null;
    public string $address = '';
    public ?string $facebook_url = null;
    public ?string $twitter_url = null;
    public ?string $instagram_url = null;
    public ?string $youtube_url = null;
    public ?string $working_hours = null;

    public $logo_path = null;
    public $favicon_path = null;

    public function mount()
    {
        $this->siteSetting = SiteSetting::firstOrFail();

        $this->site_name = $this->siteSetting->site_name;
        $this->description = $this->siteSetting->description;
        $this->email = $this->siteSetting->email;
        $this->phone = $this->siteSetting->phone;
        $this->customer_care_phone = $this->siteSetting->customer_care_phone;
        $this->hotline_number = $this->siteSetting->hotline_number;
        $this->whatsapp_number = $this->siteSetting->whatsapp_number;
        $this->address = $this->siteSetting->address;
        $this->working_hours = $this->siteSetting->working_hours;

        $this->facebook_url = $this->siteSetting->facebook_url;
        $this->twitter_url = $this->siteSetting->twitter_url;
        $this->instagram_url = $this->siteSetting->instagram_url;
        $this->youtube_url = $this->siteSetting->youtube_url;
    }

    protected function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'regex:/^[\+0-9\s\-\(\)]{7,}$/'],
            'customer_care_phone' => ['nullable', 'string', 'regex:/^[\+0-9\s\-\(\)]{7,}$/'],
            'hotline_number' => ['nullable', 'string', 'regex:/^[\+0-9\s\-\(\)]{7,}$/'],
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[\+0-9\s\-\(\)]{7,}$/'],
            'address' => ['required', 'string'],
            'working_hours' => ['nullable', 'string'],

            'facebook_url' => ['nullable', 'url'],
            'twitter_url' => ['nullable', 'url'],
            'instagram_url' => ['nullable', 'url'],
            'youtube_url' => ['nullable', 'url'],

            'logo_path' => ['nullable', 'image', 'max:2048'],
            'favicon_path' => ['nullable', 'file', 'mimes:ico,png,svg', 'max:512'],
        ];
    }

    public function update()
    {
        $validated = $this->validate();
        try {
            if ($this->logo_path instanceof UploadedFile) {
                if ($this->siteSetting->logo_path && \Storage::disk('public')->exists($this->siteSetting->logo_path)) {
                    \Storage::disk('public')->delete($this->siteSetting->logo_path);
                }
                $validated['logo_path'] = $this->logo_path->store('logos', 'public');
            } else {
                unset($validated['logo_path']);
            }

            if ($this->favicon_path instanceof UploadedFile) {
                if ($this->siteSetting->favicon_path && \Storage::disk('public')->exists($this->siteSetting->favicon_path)) {
                    \Storage::disk('public')->delete($this->siteSetting->favicon_path);
                }
                $validated['favicon_path'] = $this->favicon_path->store('favicons', 'public');
            } else {
                unset($validated['favicon_path']);
            }

            $this->siteSetting->update($validated);

            \Cache::forget('site_settings');
            \Cache::rememberForever('site_settings', function () {
                return SiteSetting::firstOrCreate();
            });

            session()->flash('success', 'Site settings updated successfully!');
            redirect()->route('settings.edit');
        } catch (\Exception $e) {
            \Log::error('Failed to update site settings: ' . $e->getMessage());
            session()->flash('error', 'Something went wrong while updating site settings.');
        }
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" timeout="1500" />
        @endif
    @endforeach

    <form wire:submit.prevent="update" enctype="multipart/form-data">
        {{-- General Settings --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">General Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="site_name" label="Site Name" model="site_name" :required="true" />
                <x-fields.text-field name="email" label="Email" model="email" type="email" :required="true" />

                <x-fields.textarea-field class="md:col-span-2" name="description" label="Description"
                    model="description" :required="true" />

                {{-- Phone Number Fields --}}
                <x-fields.text-field name="phone" label="Phone" model="phone" type="tel" :required="true" />
                <x-fields.text-field name="customer_care_phone" label="Customer Care Phone" model="customer_care_phone"
                    type="tel" />
                <x-fields.text-field name="hotline_number" label="Hotline Number" model="hotline_number"
                    type="tel" />
                <x-fields.text-field name="whatsapp_number" label="WhatsApp Number" model="whatsapp_number"
                    type="tel" />

                <x-fields.text-field name="address" label="Address" model="address" :required="true" />
                <x-fields.text-field name="working_hours" label="Working Hours" model="working_hours" />

                <div class="space-y-2.5">
                    <x-fields.upload-field name="logo_path" label="Site Logo" model="logo_path" accept="image/*"
                        :maxSize="2 * 1024 * 1024" />
                    @if ($siteSetting->logo_path)
                        <img src="{{ Storage::url($siteSetting->logo_path) }}" class="w-auto h-20 mt-1.5"
                            alt="Site Logo">
                    @endif
                </div>

                <div class="space-y-2.5">
                    <x-fields.upload-field name="favicon_path" label="Favicon" model="favicon_path" accept="image/*"
                        :maxSize="1 * 1024 * 1024" />
                    @if ($siteSetting->favicon_path)
                        <img src="{{ Storage::url($siteSetting->favicon_path) }}" class="w-auto h-20 mt-1.5"
                            alt="Favicon">
                    @endif
                </div>
            </div>
        </x-common.widget>

        {{-- Social Media Links --}}
        <x-common.widget class="bg-light pb-5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Social Media Links</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="facebook_url" label="Facebook URL" model="facebook_url" type="url" />
                <x-fields.text-field name="twitter_url" label="Twitter URL" model="twitter_url" type="url" />
                <x-fields.text-field name="instagram_url" label="Instagram URL" model="instagram_url" type="url" />
                <x-fields.text-field name="youtube_url" label="YouTube URL" model="youtube_url" type="url" />
            </div>
        </x-common.widget>

        <button type="submit" class="mt-2.5 w-full btn-primary px-5 py-2.5">
            Update Settings
        </button>
    </form>
</section>
