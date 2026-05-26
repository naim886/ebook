<h3>New Order Received</h3>
<p>Book: {{ $order->book->title }}</p>
<p>Phone: {{ $order->phone }}</p>
<p>Email: {{ $order->email }}</p>
<p>Transaction ID: {{ $order->transaction_id }}</p>
<p>Approve at: <a href="{{ route('admin.orders.approve', $order->id) }}">Approve Order</a></p>
