<x-layouts.admin :pageTitle="'Account — '.$user->full_name">
    <form method="POST" action="{{ route('admin.users.update', $user) }}"
          class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="tech-label text-cyan-glow">Edit Account</p>
                <h2 class="mt-2 font-display text-xl font-bold uppercase text-starlight">{{ $user->full_name }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="badge border {{ $user->isAdmin() ? 'border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow' : 'border-mint/30 bg-mint/10 text-mint' }}">{{ ucfirst($user->role) }}</span>
                    <span class="badge border {{ $user->isActive() ? 'border-lime-pop/30 bg-lime-pop/10 text-lime-pop' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">{{ ucfirst($user->status) }}</span>
                    <span class="badge break-email max-w-full border border-tech-border bg-void text-mist">{{ $user->email }}</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.users.index') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    ALL ACCOUNTS
                </a>
                <x-ui.confirm
                    title="Save these account changes?"
                    message="Role, status, and password updates take effect immediately. An inactive account can no longer sign in."
                    confirm-label="SAVE ACCOUNT"
                    cancel-label="GO BACK"
                    tone="primary"
                >
                    <x-slot:trigger>
                        <button type="button" class="btn-primary !px-5 !py-2.5 !text-sm">
                            <x-icon name="save" class="h-4 w-4" />
                            SAVE ACCOUNT
                        </button>
                    </x-slot:trigger>
                </x-ui.confirm>
            </div>
        </div>

        <div class="mt-8">
            @include('admin.users._form')
        </div>
    </form>
</x-layouts.admin>
