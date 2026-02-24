<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;



new class extends Component {
    use WithFileUploads;
    #[Validate('required|image|mimes:jpg,png,jpeg,gif|max:2048')]
    public $attachment;
    #[Validate('required|string|max:255')]
    public string $title = '';
    #[Validate('required|string|max:10000')]
    public string $content = '';

};
?>

<div>
    <x-layouts::app :title="__('Create Post')">
        <section>
            <div class="flex w-full flex-1 flex-col gap-4 rounded-xl mb-4">
                <flux:heading size="xl">Create Post</flux:heading>
                <flux:text>Share your thoughts with the world.</flux:text>
            </div>
            <flux:card class="overflow-hidden p-4">
                <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <flux:input label="Title" name="title" class="mb-4" :value="old('title')" />
                    @error('title')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <flux:select name="category_id" label="Category" class="mb-4">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <flux:select.option value="{{ $category->id }}" :selected="old('category_id') == $category->id">
                                {{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <flux:textarea label="Content" name="content" class="mb-4" rows="10">{{ old('content') }}
                    </flux:textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <flux:input type="file" label="Attachments" name="attachment" class="mb-4" />
                    @error('attachment')
                        <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                    @enderror

                    <flux:button type="submit" class="w-full mt-4">Create Post</flux:button>
                </form>
            </flux:card>
        </section>
    </x-layouts::app>
</div>