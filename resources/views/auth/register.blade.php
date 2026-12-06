<x-layout title="Register">
    <section class="mx-auto max-w-md px-4 py-12">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-8 shadow-2xl">
            <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">Aeron Operations</p>
            <h1 class="mt-1 text-2xl font-extrabold text-white" style="font-family: 'Syne', sans-serif;">Create Staff Account</h1>
            <p class="mt-1 text-sm text-zinc-400">Register to add flavors, record orders, and manage your stock entries.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3 text-sm text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-300">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-zinc-300">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-300">Password</label>
                    <input id="password" type="password" name="password" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
                    <p class="mt-1 text-xs text-zinc-500">Minimum 8 characters.</p>
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-zinc-300">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full rounded-xl border border-zinc-800 bg-black px-3.5 py-2.5 text-sm text-white focus:border-white focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-full bg-white px-4 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition cursor-pointer">
                    Create Account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-zinc-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-white hover:underline">Sign in</a>
            </p>
        </div>
    </section>
</x-layout>
