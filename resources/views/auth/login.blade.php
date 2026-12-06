<x-layout title="Stock Manager Login">
    <section class="mx-auto max-w-md px-4 py-12">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-8 shadow-2xl">
            <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Aeron Operations</p>
            <h1 class="mt-1 text-2xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Sign in to Stock Manager</h1>
            <p class="mt-1 text-sm text-zinc-400">Manage flavors, live stock counts, and customer orders.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-300">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-300">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:border-white focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-zinc-400">
                    <input type="checkbox" name="remember" class="rounded border-zinc-700 bg-black text-white">
                    Keep me signed in
                </label>

                <button type="submit" class="w-full rounded-full bg-white px-4 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition cursor-pointer">
                    Sign in
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Need a staff account?
                <a href="{{ route('register') }}" class="font-semibold text-white hover:underline">Register here</a>
            </p>
        </div>
    </section>
</x-layout>
