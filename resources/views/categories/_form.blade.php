<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-zinc-300">Pod Line Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
        @error('name')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-zinc-300">URL Slug (optional — auto-generated)</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="black-teo-transparent" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 font-mono text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none">
        @error('slug')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-zinc-300">Description</label>
        <textarea id="description" name="description" rows="3" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>
