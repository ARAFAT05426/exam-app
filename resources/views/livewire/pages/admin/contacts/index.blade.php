<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Contact;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'contacts' => Contact::latest()->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $contact = Contact::find($id);

            if (!$contact) {
                session()->flash('error', 'Contact not found.');
                return;
            }

            $contact->delete();

            redirect()->route('site.contacts.index');
            session()->flash('success', 'Contact deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting contact', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the contact. Please try again.');
        }
    }
}; ?>


<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-bg-primary p-5 custom-scroll overflow-x-auto">

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Email</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Phone</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Subject</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Message</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Received</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $index => $contact)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($contacts->currentPage() - 1) * $contacts->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $contact->first_name }} {{ $contact->last_name }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-mono">
                                {{ $contact->email }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $contact->phone ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-semibold">
                                {{ Str::limit($contact->subject, 15) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ Str::limit($contact->message, 25) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $contact->created_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    {{-- View button (optional modal or detail page) --}}
                                    <a href="{{ route('admin.contacts.show', $contact->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                    {{-- Delete --}}
                                    <button wire:click.prevent="delete({{ $contact->id }})"
                                        onclick="confirm('Are you sure you want to delete this message?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No contact messages found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $contacts->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 7; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 7; $j++)
                                <td class="px-5 py-2.5 text-center border border-dashed">
                                    <div class="h-5 bg-gray-200 rounded w-full mx-auto"></div>
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
