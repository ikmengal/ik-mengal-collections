<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body{font-family:DejaVu Sans, sans-serif;font-size:12px;color:#2f2a25;margin:0;padding:24px;}
        .top{width:100%;margin-bottom:22px;border-bottom:2px solid #efe5d8;padding-bottom:16px;}
        .brand-name{font-size:22px;font-weight:700;color:#8C593C;letter-spacing:1px;margin:0;}
        .muted{color:#6b6b6b;}
        .badge{display:inline-block;padding:4px 10px;border-radius:12px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;}
        .badge-success{background:#e8f5ec;color:#2f7a4b;}
        .badge-warning{background:#fff6df;color:#b07a00;}
        .badge-danger{background:#fdebec;color:#c0392b;}
        .badge-info{background:#eaf2fb;color:#2c6fb2;}
        .badge-secondary{background:#f1ece7;color:#6b5b4d;}
        .grid{width:100%;border-collapse:collapse;}
        .box{border:1px solid #e6ddd2;padding:12px;vertical-align:top;background:#fffdfa;}
        .section-title{font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:#8C593C;margin-bottom:8px;font-weight:700;}
        table.items{width:100%;border-collapse:collapse;margin-top:20px;}
        table.items th{background:#f7f2eb;border:1px solid #e6ddd2;padding:10px;text-align:left;font-size:11px;text-transform:uppercase;color:#5a4a3d;}
        table.items td{border:1px solid #e6ddd2;padding:10px;vertical-align:top;}
        .text-right{text-align:right;}
        .totals{width:320px;margin-left:auto;margin-top:16px;border-collapse:collapse;}
        .totals td{padding:7px 0;}
        .totals .grand{border-top:2px solid #d8cabb;font-weight:700;font-size:14px;padding-top:10px;color:#8C593C;}
        .footer{margin-top:30px;padding-top:12px;border-top:1px solid #e6ddd2;color:#6b6b6b;font-size:11px;text-align:center;}
        .logo{max-height:70px;max-width:180px;object-fit:contain;margin-bottom:8px;}
    </style>
</head>
<body>
@php
    $brand = \App\Models\SiteSetting::get('brand_name','IK MENGAL');
    $tagline = \App\Models\SiteSetting::get('brand_tagline','Traditional Handmade Crafts');
    $email = \App\Models\SiteSetting::get('email','');
    $phone = \App\Models\SiteSetting::get('phone','');
    $addressSetting = \App\Models\SiteSetting::get('address','');
    $logo = \App\Models\SiteSetting::get('logo');
    $logoPath = null;
    if ($logo) {
        $relative = ltrim(str_replace('/storage/','', $logo), '/');
        $candidate = public_path('storage/' . $relative);
        if (file_exists($candidate)) $logoPath = $candidate;
    }
    $stamp = \App\Models\SiteSetting::get('stamp');
    $stampPath = null;
    if ($stamp) {
        $relativeStamp = ltrim(str_replace('/storage/','', $stamp), '/');
        $candidateStamp = public_path('storage/' . $relativeStamp);
        if (file_exists($candidateStamp)) $stampPath = $candidateStamp;
    }
    $signature = \App\Models\SiteSetting::get('signature');
    $signaturePath = null;
    if ($signature) {
        $relativeSignature = ltrim(str_replace('/storage/','', $signature), '/');
        $candidateSignature = public_path('storage/' . $relativeSignature);
        if (file_exists($candidateSignature)) $signaturePath = $candidateSignature;
    }
    $status = $order->status ?? 'pending';
    $statusLabel = $order->status_label ?? ucfirst(str_replace('_',' ', $status));
    $statusColor = match($status){
        'delivered','completed' => '#2f7a4b',
        'pending' => '#b07a00',
        'cancelled','failed' => '#c0392b',
        'shipped','processing','confirmed' => '#2c6fb2',
        default => '#6b5b4d'
    };
    $payment = strtolower($order->payment_status ?? 'unpaid');
    $paymentLabel = match($payment){
        'paid' => 'Paid',
        'unpaid' => 'Unpaid',
        'refunded' => 'Refunded',
        'partial' => 'Partial',
        default => ucfirst(str_replace('_',' ', $payment))
    };
    $paymentColor = match($payment){
        'paid' => '#2f7a4b',
        'pending','unpaid' => '#b07a00',
        'failed','refunded' => '#c0392b',
        default => '#6b5b4d'
    };
@endphp
    <table class="top">
        <tr>
            <td style="width:58%;vertical-align:top;">
                @if($logoPath)
                    <img src="{{ $logoPath }}" class="logo" alt="{{ $brand }}">
                @else
                    <div class="brand-name">{{ $brand }}</div>
                    <div class="muted">{{ $tagline }}</div>
                @endif
                <div class="muted" style="margin-top:8px;line-height:1.7;">
                    @if($email){{ $email }}<br>@endif
                    @if($phone){{ $phone }}<br>@endif
                    @if($addressSetting){{ $addressSetting }}@endif
                </div>
            </td>
            <td class="text-right" style="width:42%;vertical-align:top;">
                <div style="font-size:24px;font-weight:700;color:#2f2a25;">INVOICE</div>
                <div style="margin-top:10px;line-height:1.8;">
                    <div><strong>Invoice / Order #:</strong> {{ $order->order_number }}</div>
                    <div><strong>Date:</strong> {{ $order->created_at?->format('d M Y, h:i A') }}</div>
                    <div><strong>Order Status:</strong> <span style="font-weight:700;color:{{ $statusColor }};">{{ $statusLabel }}</span></div>
                    <div><strong>Payment Status:</strong> <span style="font-weight:700;color:{{ $paymentColor }};">{{ $paymentLabel }}</span></div>
                </div>
            </td>
        </tr>
    </table>

    <table class="grid">
        <tr>
            <td class="box" width="50%">
                <div class="section-title">Bill To</div>
                <strong style="font-size:13px;">{{ $order->customer_name }}</strong><br>
                <span class="muted">{{ $order->email }}</span><br>
                {{ $order->phone }}<br><br>
                {{ $order->address ?? $order->address_line1 ?? '—' }}<br>
                {{ collect([$order->city, $order->postal_code, $order->country])->filter()->implode(', ') }}
            </td>
            <td class="box" width="50%">
                <div class="section-title">Order Details</div>
                <table style="width:100%;border-collapse:collapse;">
                    <tr><td style="padding:3px 0;" class="muted">Payment Method</td><td style="padding:3px 0;"><strong>{{ $order->payment_method ? strtoupper(str_replace('_',' ',$order->payment_method)) : '—' }}</strong></td></tr>
                    <tr><td style="padding:3px 0;" class="muted">Payment Status</td><td style="padding:3px 0;"><span style="font-weight:700;color:{{ $paymentColor }};">{{ $paymentLabel }}</span></td></tr>
                    <tr><td style="padding:3px 0;" class="muted">Order Status</td><td style="padding:3px 0;"><span style="font-weight:700;color:{{ $statusColor }};">{{ $statusLabel }}</span></td></tr>
                </table>
                @if($order->notes)
                    <div style="margin-top:10px;"><span class="muted">Notes:</span><br>{{ $order->notes }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:40px;">#</th>
                <th>Product</th>
                <th>SKU</th>
                <th class="text-right" style="width:110px;">Price</th>
                <th class="text-right" style="width:60px;">Qty</th>
                <th class="text-right" style="width:120px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $item->product_name }}</strong></td>
                <td>{{ $item->product_sku ?: '—' }}</td>
                <td class="text-right">PKR {{ number_format((float)$item->price, 2) }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">PKR {{ number_format((float)$item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td class="muted">Subtotal</td><td class="text-right">PKR {{ number_format((float)$order->subtotal, 2) }}</td></tr>
        <tr><td class="muted">Shipping</td><td class="text-right">PKR {{ number_format((float)$order->shipping_cost, 2) }}</td></tr>
        <tr><td class="grand">Grand Total</td><td class="text-right grand">PKR {{ number_format((float)$order->total, 2) }}</td></tr>
    </table>

    <table style="width:100%;margin-top:24px;">
        <tr>
            <td style="width:60%;vertical-align:bottom;" class="muted">
                @if($signaturePath)
                    <img src="{{ $signaturePath }}" alt="Authorized Signature" style="max-height:70px;max-width:200px;object-fit:contain;display:block;margin-bottom:6px;">
                @else
                    <div style="height:50px;"></div>
                @endif
                <div style="border-top:1px solid #d8cabb;width:220px;margin-top:8px;"></div>
                <div style="margin-top:6px;">Authorized Signature</div>
            </td>
            <td style="width:40%;vertical-align:bottom;text-align:right;">
                @if($stampPath)
                    <div style="text-align:right;">
                        <img src="{{ $stampPath }}" alt="Company Stamp" style="max-height:110px;max-width:180px;object-fit:contain;">
                        <div class="muted" style="font-size:10px;margin-top:4px;">Company Stamp</div>
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <div class="footer">
        Thank you for shopping with <strong>{{ $brand }}</strong>.<br>
        This is a system-generated invoice.
    </div>
</body>
</html>
