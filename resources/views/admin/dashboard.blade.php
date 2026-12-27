<x-app-layout :admin="true">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h1 class="h3 fw-bold mb-0">{{ __('All Orders') }}</h1>
            <span class="badge bg-success-subtle text-success border border-success py-2 px-3">
                <span class="live-dot"></span>{{ __('Live - refreshing every 5s') }}
            </span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted small">{{ __('Pending') }}</div>
                    <div id="statPending" class="h4 fw-bold text-danger mb-0">0</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted small">{{ __('Approved today') }}</div>
                    <div id="statApproved" class="h4 fw-bold text-success mb-0">0</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted small">{{ __('Total today') }}</div>
                    <div id="statTotal" class="h4 fw-bold text-primary mb-0">0</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3">
                    <div class="text-muted small">{{ __('Revenue today') }}</div>
                    <div id="statRevenue" class="h4 fw-bold text-dark mb-0">{{ __('Rs.') }} 0</div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Pizza') }}</th>
                            <th>{{ __('Qty') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Placed') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="ordersBody">
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">{{ __('Loading...') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const i18n = {
            noOrders: @json(__('No orders yet.')),
            approve: @json(__('Approve')),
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
                const res = await fetch('{{ route('admin.orders.json') }}');
                if (!res.ok) return;
                const payload = await res.json();
                const { stats, orders } = payload;

                document.getElementById('statPending').textContent = stats.pending;
                document.getElementById('statApproved').textContent = stats.approved_today;
                document.getElementById('statTotal').textContent = stats.total_today;
                document.getElementById('statRevenue').textContent = `${i18n.currency} ${stats.revenue_today}`;

                const body = document.getElementById('ordersBody');
                if (!orders.length) {
                    body.innerHTML = `<tr><td colspan="8" class="text-center py-4 text-muted">${escapeHtml(i18n.noOrders)}</td></tr>`;
                    return;
                }

                body.innerHTML = orders.map(o => `
                    <tr>
                        <td>${escapeHtml(o.id)}</td>
                        <td>${escapeHtml(o.customer)}</td>
                        <td>${escapeHtml(o.pizza)}</td>
                        <td>${escapeHtml(o.quantity)}</td>
                        <td>${escapeHtml(i18n.currency)} ${escapeHtml(o.total)}</td>
                        <td>${escapeHtml(o.placed_at)}</td>
                        <td>
                            <span class="badge bg-${o.status === 'approved' ? 'success' : 'warning text-dark'}">
                                ${escapeHtml(o.status_label ?? o.status)}
                            </span>
                        </td>
                        <td>
                            ${o.status === 'pending'
                                ? `<button class="btn btn-sm btn-success" onclick="approve(${Number(o.id)})">${escapeHtml(i18n.approve)}</button>`
                                : '-'}
                        </td>
                    </tr>
                `).join('');
            } catch (e) {
                console.error(e);
            }
        }

        async function approve(id) {
            await fetch(`/admin/orders/${id}/approve`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });
            loadOrders();
        }

        loadOrders();
        setInterval(loadOrders, 5000);
    </script>
    @endpush
</x-app-layout>
