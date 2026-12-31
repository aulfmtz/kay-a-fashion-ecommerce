<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <title>Profile</title>
</head>
<body>
    
    @include('header')
    @php
        $currentSection = request('section', 'account');
    @endphp
    <main>
        <div class="profile-wrapper">
            
            @if(session('success'))
                <div style="width: 100%; background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="page-title">Profile</h1>

            <div class="profile-sidebar">
                <div class="user-summary-box">
                    <i class="far fa-user user-icon-large"></i>
                    <div class="user-info">
                        <h3>{{ Auth::user()->username }}</h3>
                        <p>{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <ul class="profile-menu">
                    <li class="{{ ($currentSection == 'account' || $currentSection == 'edit_account') ? 'active' : '' }}">
                        <a href="{{ route('profile', ['section' => 'account']) }}">Account Information</a>
                    </li>
                    <li class="{{ ($currentSection == 'address' || $currentSection == 'edit_address') ? 'active' : '' }}">
                        <a href="{{ route('profile', ['section' => 'address']) }}">Address</a>
                    </li>
                    <li class="{{ $currentSection == 'order' ? 'active' : '' }}">
                        <a href="{{ route('profile', ['section' => 'order']) }}">My Order</a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST" id="logout-form" style="margin:0;" onsubmit="return confirm('Apakah Anda yakin ingin keluar?');">
                            @csrf
                            <button type="submit" class="btn-logout-menu">Log Out</button>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="profile-content">
                @if($currentSection == 'account')
                    <div class="section-header">
                        <h2 class="section-title" style="margin-bottom:0;">Account Information</h2>
                        <div class="action-buttons">
                            <a href="{{ route('profile', ['section' => 'edit_account']) }}" class="btn-action btn-edit">Edit</a> 	
                            <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">Delete Account</button>
                            </form>
                        </div>
                    </div>

                    <div class="info-display-group">
                        <div class="info-item">
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Name</p>
                            <div class="info-box">{{ Auth::user()->username }}</div>
                        </div>
                        <div class="info-item">
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Email</p>
                            <div class="info-box">{{ Auth::user()->email }}</div>
                        </div>
                        <div class="info-item">
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Phone</p>
                            <div class="info-box">{{ Auth::user()->phone }}</div>
                        </div>
                    </div>


                @elseif($currentSection == 'edit_account')
                    <div class="section-header">
                        <h2 class="section-title" style="margin-bottom:0;">Edit Account</h2>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="info-display-group">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Name</p>
                            <input type="text" name="username" value="{{ Auth::user()->username }}" class="info-box" required>
                        </div>
                        <div>
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Email</p>
                            <input type="email" name="email" value="{{ Auth::user()->email }}" class="info-box" required>
                        </div>
                        <div>
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Phone</p>
                            <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="info-box" required>
                        </div>
                        
                        <input type="hidden" name="address" value="{{ Auth::user()->address }}">

                        <div class="action-buttons" style="margin-top: 10px;">
                            <a href="{{ route('profile', ['section' => 'account']) }}" class="btn-action" style="background:#ccc; border-color:#ccc; margin-right:10px;">Cancel</a>
                            <button type="submit" class="btn-action btn-edit" style="background:#000; color:#fff;">Save Changes</button>
                        </div>
                    </form>


                @elseif($currentSection == 'address')
                    <div class="section-header">
                        <h2 class="section-title" style="margin-bottom:0;">Address Book</h2>
                        <div class="action-buttons">
                            <a href="{{ route('profile', ['section' => 'edit_address']) }}" class="btn-action btn-edit">Edit Address</a>
                        </div>
                    </div>

                    <div class="info-display-group">
                        <div>
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Main Address</p>
                            <div class="info-box" style="min-height: 80px; align-items: flex-start;">
                                {{ Auth::user()->address }}
                            </div>
                        </div>
                    </div>

                @elseif($currentSection == 'edit_address')
                    <div class="section-header">
                        <h2 class="section-title" style="margin-bottom:0;">Edit Address</h2>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="info-display-group">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="address_edit_mode" value="1">
                        <input type="hidden" name="username" value="{{ Auth::user()->username }}">
                        <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                        <input type="hidden" name="phone" value="{{ Auth::user()->phone }}">

                        <div>
                            <p style="margin:0 0 5px 0; font-size:12px; color:#666; font-weight:600;">Main Address</p>
                            <textarea name="address" rows="4" class="info-box" required>{{ Auth::user()->address }}</textarea>
                        </div>

                        <div class="action-buttons" style="margin-top: 10px;">
                            <a href="{{ route('profile', ['section' => 'address']) }}" class="btn-action" style="background:#ccc; border-color:#ccc; margin-right:10px;">Cancel</a>
                            <button type="submit" class="btn-action btn-edit" style="background:#000; color:#fff;">Save Address</button>
                        </div>
                    </form>

                @elseif($currentSection == 'order')
                    <div class="section-header">
                        <h2 class="section-title">My Order History</h2>
                    </div>
                    
                    @if($orders->isEmpty())
                        <p>Belum ada riwayat pesanan.</p>
                    @else
                        <table class="order-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Courier</th> {{-- NEW --}}
                                    <th>Total Amount</th>
                                    <th style="width: 140px;">Action</th>
                                    <th></th> {{-- toggle icon --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr class="order-main-row" data-order-id="{{ $order->orderID }}">
                                    <td>#{{ $order->orderID }}</td>
                                    <td>{{ date('d M Y', strtotime($order->order_date)) }}</td>
                                    <td>
                                        <span class="status-badge" style="
                                            background-color: {{ $order->status == 'Sudah diterima' ? '#d4edda' : ($order->status == 'Sudah dibayar' ? '#cce5ff' : ($order->status == 'Pending' ? '#fff3cd' : '#f8d7da')) }};
                                            color: {{ $order->status == 'Sudah diterima' ? '#155724' : ($order->status == 'Sudah dibayar' ? '#004085' : ($order->status == 'Pending' ? '#856404' : '#721c24')) }};
                                            font-weight: 600;">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    {{-- COURIER --}}
                                    <td>
                                        @if($order->shipping)
                                            {{ $order->shipping->carrier }} - 
                                            Rp {{ number_format($order->shipping->shipping_cost, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    
                                    {{-- KOLOM AKSI --}}
                                    <td>
                                        @if($order->status == 'Pending')
                                            <form action="{{ route('order.update.status', $order->orderID) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="new_status" value="Sudah dibayar">
                                                <button type="submit" class="btn-order-action btn-pay">Sudah Bayar</button>
                                            </form>
                                        @elseif($order->status == 'Sudah dibayar')
                                            <form action="{{ route('order.update.status', $order->orderID) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="new_status" value="Sudah diterima">
                                                <button type="submit" class="btn-order-action btn-receive">Sudah Diterima</button>
                                            </form>
                                        @elseif($order->status == 'Sudah diterima' || $order->status == 'Completed' || $order->status == 'Delivered')
                                            <button type="button" class="btn-order-action btn-disabled" disabled>Selesai</button>
                                        @else
                                            <button type="button" class="btn-order-action btn-disabled" disabled>No Action</button>
                                        @endif
                                    </td>
                                    
                                    {{-- ICON TOGGLE DETAIL --}}
                                    <td style="width: 20px;">
                                        <i class="fas fa-chevron-down toggle-detail" style="cursor: pointer;"></i>
                                    </td>
                                </tr>

                                {{-- DETAIL ORDER (ORDER SUMMARY) --}}
                                <tr class="order-detail-row" id="detail-{{ $order->orderID }}">
                                    <td colspan="7">
                                        <div class="detail-content-summary">
                                            <h2 class="section-title" style="margin-top:0; border-bottom: none; padding-bottom: 0;">ORDER SUMMARY</h2>
                                            
                                            <div class="items-scroll" style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                                                @php $currentSubtotal = 0; @endphp
                                                @foreach($order->items ?? [] as $item)
                                                <div class="item-preview">
                                                    <img src="{{ asset($item->image_url ?? '') }}" alt="{{ $item->product_name ?? 'Item' }}">
                                                    <div class="item-info">
                                                        <h4 style="margin: 0;">{{ $item->product_name ?? 'Product Detail Missing' }}</h4>
                                                        @php 
                                                            $price = $item->price ?? 0;
                                                            $qty = $item->quantity ?? 0;
                                                            $subtotal = $price * $qty;
                                                            $currentSubtotal += $subtotal; 
                                                        @endphp
                                                        <p style="margin: 5px 0 0;">{{ $qty }} x Rp {{ number_format($price, 0, ',', '.') }}</p>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            
                                            <div class="summary-row">
                                                <span>Subtotal</span>
                                                <span>Rp {{ number_format($currentSubtotal, 0, ',', '.') }}</span>
                                            </div>
                                           <div class="summary-row">
                                                <span>Shipping</span>
                                                <span>
                                                    @if($order->shipping)
                                                        {{ $order->shipping->carrier }} -
                                                        Rp {{ number_format($order->shipping->shipping_cost, 0, ',', '.') }}
                                                    @else
                                                        -
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="summary-row total">
                                                <span>Total</span>
                                                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                            </div>
                                            
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table> 
                    @endif
                @endif

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleIcons = document.querySelectorAll('.toggle-detail');

            toggleIcons.forEach(icon => {
                icon.addEventListener('click', () => {
                    const row = icon.closest('.order-main-row');
                    if (!row) return;

                    const orderId = row.dataset.orderId;
                    const detailRow = document.getElementById(`detail-${orderId}`);

                    if (detailRow) {
                        const isVisible = detailRow.style.display === 'table-row';
                        detailRow.style.display = isVisible ? 'none' : 'table-row';
                        icon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(180deg)';
                    }
                });
            });
        });
    </script>
</body>
</html>
