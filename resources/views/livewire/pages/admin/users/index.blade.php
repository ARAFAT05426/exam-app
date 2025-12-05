<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\User;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // Filter by role
    public $roleFilter = 'all';

    // Search functionality
    public $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        $query = User::latest();

        // Apply role filter if not 'all'
        if ($this->roleFilter !== 'all') {
            $query->where('role', $this->roleFilter);
        }

        // Apply search if provided
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }

        return [
            'users' => $query->paginate(10),
            'roles' => ['all', 'student', 'admin'],
        ];
    }

    public function delete($id): void
    {
        try {
            $user = User::find($id);

            if (!$user) {
                session()->flash('error', 'User not found.');
                return;
            }

            // Prevent deletion of the currently authenticated admin
            if (auth()->user()->id == $id) {
                session()->flash('error', 'You cannot delete your own account.');
                return;
            }

            $user->delete();

            redirect()->route('admin.users.index');
            session()->flash('success', 'User deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting user', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the user. Please try again.');
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-background p-5 custom-scroll overflow-x-auto">
        <div class="mb-5 grid grid-cols-1 md:grid-cols-2 items-center gap-2.5">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-1.5">
                {{-- Search Bar --}}
                <div class="relative lg:col-span-2">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Search users by name, email, or phone..."
                        class="bg-transparent w-full px-5 py-3 pl-10 text-sm border-0.25 border-border border-opacity-50 rounded-xs outline-none focus:ring-0 transition-all">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 size-5 opacity-75" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                {{-- Role Filter --}}
                <select wire:model.live="roleFilter"
                    class="bg-transparent px-5 py-1.5 text-sm border-0.25 outline-none focus:ring-0 cursor-pointer">
                    @foreach ($roles as $role)
                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Email</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Phone</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Location</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Role</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Joined</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $user->name }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed ">
                                {{ $user->email }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $user->phone ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $user->city ? $user->city . ', ' . $user->state : '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <span
                                    class="px-2 py-1 text-xs rounded
                                    @if ($user->role === 'admin') bg-red-100 text-red-800
                                    @elseif ($user->role === 'teacher') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $user->created_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    {{-- View button --}}
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                    {{-- Delete --}}
                                    @if (auth()->user()->id != $user->id)
                                        <button wire:click.prevent="delete({{ $user->id }})"
                                            onclick="confirm('Are you sure you want to delete this user?') || event.stopImmediatePropagation()"
                                            class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                            title="Delete">
                                            <x-icons.trash class="size-4" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $users->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="8" />
        </div>
    </div>
</section>
