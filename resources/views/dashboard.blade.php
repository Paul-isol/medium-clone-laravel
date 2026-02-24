<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        @forelse ($posts as $post)
            <flux:card class="overflow-hidden">
                <div class="flex flex-col md:flex-row md:h-[300px]">
                    {{-- Image: on top for mobile, on the right for desktop --}}
                    <div class="h-48 shrink-0 md:order-last md:w-1/2 md:h-full">
                        <img class="w-full h-full object-cover"
                            src="{{ Storage::url($post->image) }}"
                            alt="image" />
                    </div>
                    {{-- Content --}}
                    <div class="flex flex-col p-4 md:w-1/2 md:h-full">
                        <flux:heading size="xl">{{ $post->title }}</flux:heading>
                        <flux:text class="py-4 line-clamp-4">{{ $post->content }}</flux:text>
                        <flux:button icon:trailing="arrow-right" class="mt-4 md:mt-auto w-fit">Read More</flux:button>
                    </div>
                </div>
            </flux:card>
        @empty
            <div class="flex flex-col items-center justify-center py-24 gap-4 text-center">
                <flux:icon.newspaper class="size-16 text-zinc-400" />
                <flux:heading size="xl">No posts yet</flux:heading>
                <flux:text class="max-w-sm">It looks like there are no posts here yet. Be the first to share something with
                    the world.</flux:text>
                <flux:button href="{{ route('post.create') }}" icon="plus" variant="primary" class="mt-2">
                    Create a Post</flux:button>
            </div>
        @endforelse
        <div class="flex justify-end mt-2 border-t border-gray-200 py-4">
            {{ $posts->links() }}
        </div>
    </div>
</x-layouts::app>