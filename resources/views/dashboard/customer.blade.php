<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="h4 fw-bold mb-0">{{ __('My Orders') }}</h1>
            <a href="{{ route('menu.index') }}" class="btn btn-danger btn-sm fw-semibold">{{ __('+ Order Pizza') }}</a>
        </div>
    </x-slot>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0">{{ __('Order History') }}</h2>
            <span class="badge bg-success-subtle text-success border border-success py-2 px-3">
                <span class="live-dot"></span>{{ __('Live - refreshing every 5s') }}
            </span>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ __('Pizza') }}</th>
                            <th>{{ __('Qty') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Placed') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody id="ordersBody">
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ __($order->pizza->name) }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>{{ __('Rs.') }} {{ number_format($order->total(), 2) }}</td>
                                <td>{{ $order->created_at->format('h:i A') }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'approved' ? 'success' : 'warning text-dark' }}">
                                        {{ __($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    {{ __('No orders yet.') }} <a href="{{ route('menu.index') }}">{{ __('Order your first pizza!') }}</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <p class="text-muted small mt-3">{{ __('Note: Status updates automatically within 5 seconds when admin approves your order.') }}</p>
    </div>

    @push('scripts')
    <script>
        const i18n = {
            noOrders: @json(__('No orders yet.')),
            currency: @json(__('Rs.')),
        };

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        async function loadOrders() {
            try {
                const res = await fetch('{{ route('dashboard.customer.json') }}');
                if (!res.ok) return;
                const data = await res.json();
                const body = document.getElementById('ordersBody');

                if (!data.length) {
                    body.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">${escapeHtml(i18n.noOrders)}</td></tr>`;
                    return;
                }

                body.innerHTML = data.map(o => `
                    <tr>
                        <td>${escapeHtml(o.id)}</td>
                        <td>${escapeHtml(o.pizza)}</td>
                        <td>${escapeHtml(o.quantity)}</td>
                        <td>${escapeHtml(i18n.currency)} ${escapeHtml(o.total)}</td>
                        <td>${escapeHtml(o.placed_at)}</td>
                        <td>
                            <span class="badge bg-${o.status === 'approved' ? 'success' : 'warning text-dark'}">
                                ${escapeHtml(o.status_label ?? o.status)}
                            </span>
                        </td>
                    </tr>
                `).join('');
            } catch (e) {
                console.error(e);
            }
        }

        setInterval(loadOrders, 5000);
    </script>
    @endpush
</x-app-layout>
