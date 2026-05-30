<section class="panel admin-table-gap" id="orders-table">
    <div class="panel-head">
        <div>
            <h2>Order Management</h2>
            <p>Recent orders, status updates, search, and date sorting powered by session arrays.</p>
        </div>
        <button type="button" class="secondary-action" data-sort-table="orders-table">Sort by date</button>
    </div>

    <div class="admin-filter-bar">
        <input type="search" placeholder="Search order ID, food, customer..." data-admin-search="orders-table">
        <select data-admin-filter="orders-table" data-filter-key="status">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="preparing">Preparing</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="table-wrap">
        <table class="history-table admin-data-table" id="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Foods</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($adminOrders as $order)
                    @php($status = strtolower($order['delivery_status'] ?? $order['status'] ?? 'pending'))
                    <tr data-searchable="{{ strtolower(($order['order_number'] ?? '').' '.($order['foods'] ?? '').' '.data_get($order, 'customer.full_name', '')) }}" data-status="{{ $status }}" data-date="{{ strtotime($order['created_at'] ?? now()) }}">
                        <td>{{ $order['order_number'] ?? $order['id'] }}</td>
                        <td>
                            <strong>{{ data_get($order, 'customer.full_name', 'Hostel Guest') }}</strong>
                            <small>{{ data_get($order, 'customer.hostel_block', 'Block A') }} {{ data_get($order, 'customer.room_number', '') }}</small>
                        </td>
                        <td>{{ $order['foods'] ?? 'No items listed' }}</td>
                        <td>PHP{{ number_format((float) ($order['total'] ?? 0), 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', $order['id'] ?? $order['order_number']) }}" class="inline-status-form">
                                @csrf
                                @method('PATCH')
                                <select class="status-select {{ $status }}" name="delivery_status" onchange="this.form.submit()">
                                    @foreach (['Pending', 'Preparing', 'Delivered', 'Cancelled'] as $option)
                                        <option value="{{ $option }}" {{ strtolower($option) === $status ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>{{ \Illuminate\Support\Carbon::parse($order['created_at'] ?? now())->format('M d, Y h:i A') }}</td>
                        <td>
                            <button type="button" class="secondary-button" data-admin-modal="order-modal">View Details</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
