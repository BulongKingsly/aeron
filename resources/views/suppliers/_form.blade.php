<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-zinc-300">Supplier Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $supplier->name ?? '') }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
        @error('name')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="contact_email" class="block text-sm font-medium text-zinc-300">Contact Email</label>
        <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $supplier->contact_email ?? '') }}" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
        @error('contact_email')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-zinc-300">Phone Number</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}" class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
        @error('phone')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>
