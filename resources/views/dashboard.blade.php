{{-- resources/views/dashboard.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-blue-100 p-4 rounded">
                            <h4 class="font-bold">Total Orders</h4>
                            <p class="text-2xl">{{ auth()->user()->orders()->count() }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded">
                            <h4 class="font-bold">Wishlist Items</h4>
                            <p class="text-2xl">{{ auth()->user()->wishlists()->count() }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded">
                            <h4 class="font-bold">Cart Items</h4>
                            <p class="text-2xl">{{ auth()->user()->carts()->count() }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-xl font-bold mb-3">Recent Orders</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                @foreach(auth()->user()->orders()->latest()->take(5)->get() as $order)
                                    <tr>
                                        <td class="px-6 py-4">{{ $order->order_number }}</td>
                                        <td class="px-6 py-4">${{ number_format($order->total, 2) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs rounded {{ $order->status == 'completed' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
