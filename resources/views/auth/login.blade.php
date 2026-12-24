<x-layouts.app title="Login">
    <div class="flex w-full items-center justify-center py-4 sm:py-8">
        <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-gray-900">Login</h1>
                <p class="mt-1 text-sm text-gray-500">Sign in to your account to continue.</p>
            </div>

            @if(session('success'))
                <div class="mt-6">
                    <x-alert :message="session('success')" />
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input
                    id="email"
                    name="email"
                    label="Email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                />

                <x-form-input
                    id="password"
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <div class="pt-2">
                    <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Login
                    </button>
                </div>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
