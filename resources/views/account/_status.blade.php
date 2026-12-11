@php $map = ['paid' => 'pill-green', 'pending' => 'pill-amber', 'failed' => 'pill-red', 'cancelled' => 'pill-gray', 'refunded' => 'pill-gray']; @endphp
<span class="pill {{ $map[$status] ?? 'pill-gray' }}">{{ ucfirst($status) }}</span>
