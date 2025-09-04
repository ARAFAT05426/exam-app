<?php

use App\Models\SiteSetting;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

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
    public ?string $working_hours = null;
    public ?string $facebook_url = null;
    public ?string $twitter_url = null;
    public ?string $instagram_url = null;
    public ?string $youtube_url = null;

    // Remove initial null values for file uploads
    public $logo_path;
    public $favicon_path;
    public ?string $existing_logo = null;
    public ?string $existing_favicon = null;

    public function mount(): void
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

        $this->existing_logo = $this->siteSetting->logo_path;
        $this->existing_favicon = $this->siteSetting->favicon_path;
    }

    protected function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'], // Increased limit
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:6', 'max:20'],
            'customer_care_phone' => ['nullable', 'string', 'min:6', 'max:20'],
            'hotline_number' => ['nullable', 'string', 'min:6', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'min:6', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'working_hours' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'logo_path' => ['nullable', 'image', 'max:3584'], // 3.5MB
            'favicon_path' => ['nullable', 'file', 'mimes:ico,png,svg', 'max:512'], // 512KB
        ];
    }

    public function update()
    {
        $uploadedFiles = [];

        try {
            $validated = $this->validate();

            // Handle logo upload
            if ($this->logo_path instanceof UploadedFile) {
                // Delete old logo if exists
                if ($this->siteSetting->logo_path || Storage::disk('public')->exists($this->siteSetting->logo_path)) {
                    Storage::disk('public')->delete($this->siteSetting->logo_path);
                }
                $validated['logo_path'] = $this->logo_path->store('logos', 'public');
                $uploadedFiles[] = $validated['logo_path'];
            } else {
                unset($validated['logo_path']);
            }

            // Handle favicon upload
            if ($this->favicon_path instanceof UploadedFile) {
                // Delete old favicon if exists
                if ($this->siteSetting->favicon_path || Storage::disk('public')->exists($this->siteSetting->favicon_path)) {
                    Storage::disk('public')->delete($this->siteSetting->favicon_path);
                }
                $validated['favicon_path'] = $this->favicon_path->store('favicons', 'public');
                $uploadedFiles[] = $validated['favicon_path'];
            } else {
                unset($validated['favicon_path']);
            }

            <?php

// Handle logo upload
if ($this->logo_path instanceof UploadedFile) {
    // Delete old logo if exists
    if ($this->siteSetting->logo_path && Storage::disk('public')->exists($this->siteSetting->logo_path)) {
        Storage::disk('public')->delete($this->siteSetting->logo_path);
    }

    // Store the file and get the path
    $logoPath = $this->logo_path->store('logos', 'public');
    $validated['logo_path'] = $logoPath;
    $uploadedFiles[] = $logoPath;

    // The file will be accessible via /storage/logos/filename.ext
    // due to your .htaccess rule: RewriteRule ^storage/(.*)$ public/storage/$1 [L]

} else {
    unset($validated['logo_path']);
}

// Handle favicon upload
if ($this->favicon_path instanceof UploadedFile) {
    // Delete old favicon if exists
    if ($this->siteSetting->favicon_path && Storage::disk('public')->exists($this->siteSetting->favicon_path)) {
        Storage::disk('public')->delete($this->siteSetting->favicon_path);
    }

    // Store the file and get the path
    $faviconPath = $this->favicon_path->store('favicons', 'public');
    $validated['favicon_path'] = $faviconPath;
    $uploadedFiles[] = $faviconPath;

    // The file will be accessible via /storage/favicons/filename.ext
    // due to your .htaccess rule: RewriteRule ^storage/(.*)$ public/storage/$1 [L]

} else {
    unset($validated['favicon_path']);
}

// Helper method to get the public URL for images
// This works with your .htaccess redirect rule
public function getImageUrl($storagePath)
{
    if (!$storagePath) {
        return null;
    }

    // Your .htaccess redirects /storage/* to /public/storage/*
    // So we can use /storage/ prefix for public URLs
    return url('/storage/' . $storagePath);
}

// Usage examples:
// Logo URL: $this->getImageUrl($siteSetting->logo_path)
// Output: https://yourdomain.com/storage/logos/filename.jpg
// This gets redirected to: public/storage/logos/filename.jpg by .htaccess

// Favicon URL: $this->getImageUrl($siteSetting->favicon_path)
// Output: https://yourdomain.com/storage/favicons/filename.ico
// This gets redirected to: public/storage/favicons/filename.ico by .htaccess

            // Update the model
            $this->siteSetting->update($validated);

            // Refresh the model to get updated data
            $this->siteSetting->refresh();

            // Update existing file paths for display
            if (isset($validated['logo_path'])) {
                $this->existing_logo = $validated['logo_path'];
            }
            if (isset($validated['favicon_path'])) {
                $this->existing_favicon = $validated['favicon_path'];
            }

            // Update cache with fresh data
            Cache::forget('site_settings');
            Cache::rememberForever('site_settings', function () {
                return $this->siteSetting->fresh();
            });

            // Reset file upload properties
            $this->reset(['logo_path', 'favicon_path']);

            session()->flash('success', 'Site settings updated successfully!');

            return redirect()->route('settings.edit');
        } catch (ValidationException $e) {
            // Clean up any uploaded files on validation failure
            foreach ($uploadedFiles as $file) {
                if (Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }

            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);

            throw $e;
        } catch (\Illuminate\Database\QueryException $e) {
            // Clean up uploaded files
            foreach ($uploadedFiles as $file) {
                if (Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }

            Log::error('Database error while updating site settings', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Database error occurred. Please try again.',
            ]);
        } catch (\Exception $e) {
            // Clean up uploaded files
            foreach ($uploadedFiles as $file) {
                if (Storage::disk('public')->exists($file)) {
                    Storage::disk('public')->delete($file);
                }
            }

            Log::error('Site settings update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while updating site settings. Please try again.',
            ]);
        }
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update" enctype="multipart/form-data">
        {{-- General Settings --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">General Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="site_name" label="Site Name" model="site_name" :required="true"
                    :error="$errors->first('site_name')" />

                <x-fields.text-field name="email" label="Email" model="email" type="email" :required="true"
                    :error="$errors->first('email')" />

                <x-fields.textarea-field class="md:col-span-2" name="description" label="Description"
                    model="description" :required="true" rows="3" :error="$errors->first('description')" />

                <x-fields.text-field name="address" label="Address" model="address" :required="true"
                    :error="$errors->first('address')" />

                <x-fields.text-field name="working_hours" label="Working Hours" model="working_hours"
                    :error="$errors->first('working_hours')" />
            </div>
        </x-common.widget>

        {{-- Contact Information --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Contact Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="phone" label="Phone" model="phone" type="tel" :required="true"
                    :error="$errors->first('phone')" />

                <x-fields.text-field name="customer_care_phone" label="Customer Care Phone" model="customer_care_phone"
                    type="tel" :error="$errors->first('customer_care_phone')" />

                <x-fields.text-field name="hotline_number" label="Hotline Number" model="hotline_number" type="tel"
                    :error="$errors->first('hotline_number')" />

                <x-fields.text-field name="whatsapp_number" label="WhatsApp Number" model="whatsapp_number"
                    type="tel" :error="$errors->first('whatsapp_number')" />
            </div>
        </x-common.widget>

        {{-- Brand Assets --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Brand Assets</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <div class="space-y-2.5">
                    <x-fields.upload-field name="logo_path" label="Site Logo" model="logo_path" accept="image/*"
                        :maxSize="2 * 1024 * 1024" :error="$errors->first('logo_path')" />
                    @if ($existing_logo)
                        <img src="{{ Storage::url($existing_logo) }}" class="w-auto h-20 mt-1.5" alt="Site Logo">
                    @endif
                </div>

                <div class="space-y-2.5">
                    <x-fields.upload-field name="favicon_path" label="Favicon" model="favicon_path"
                        accept=".ico,.png,.svg" :maxSize="1 * 1024 * 1024" :error="$errors->first('favicon_path')" />
                    @if ($existing_favicon)
                        <img src="{{ Storage::url($existing_favicon) }}" class="w-auto h-20 mt-1.5" alt="Favicon">
                    @endif
                </div>
            </div>
        </x-common.widget>

        {{-- Social Media Links --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Social Media Links</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="facebook_url" label="Facebook URL" model="facebook_url" type="url"
                    :error="$errors->first('facebook_url')" />

                <x-fields.text-field name="twitter_url" label="Twitter URL" model="twitter_url" type="url"
                    :error="$errors->first('twitter_url')" />

                <x-fields.text-field name="instagram_url" label="Instagram URL" model="instagram_url" type="url"
                    :error="$errors->first('instagram_url')" />

                <x-fields.text-field name="youtube_url" label="YouTube URL" model="youtube_url" type="url"
                    :error="$errors->first('youtube_url')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Settings
        </button>
    </form>
</section>
