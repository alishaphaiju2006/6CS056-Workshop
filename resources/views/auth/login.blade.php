<x-layouts.app title="Login">

    <div class="mx-auto mt-10 max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <h1 class="mb-6 text-center text-3xl font-bold text-gray-900">Login</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <button type="submit"
                    class="w-full rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                Login
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Register</a>
        </p>

    </div>

</x-layouts.app>
