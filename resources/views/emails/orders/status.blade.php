<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>{{ $headline }}</title>
  <style>
    @media only screen and (max-width: 620px) {
      .email-wrap { padding: 12px 8px !important; }
      .container { width: 100% !important; border-radius: 10px !important; }
      .px { padding-left: 18px !important; padding-right: 18px !important; }
      .py-header { padding-top: 22px !important; padding-bottom: 22px !important; }
      .hero-title { font-size: 24px !important; line-height: 1.3 !important; }
      .stack-col { display: block !important; width: 100% !important; box-sizing: border-box !important; }
      .stack-col-pad { padding-top: 0 !important; }
      .summary-cell { padding: 12px 14px !important; }
      .items-table th, .items-table td { padding: 10px 6px !important; font-size: 13px !important; }
      .cta-btn { display: block !important; width: 100% !important; box-sizing: border-box !important; text-align: center !important; }
      .footer-pad { padding: 18px !important; }
    }
  </style>
</head>
<body style="margin:0;padding:0;background-color:#f4f1ee;font-family:Arial,Helvetica,sans-serif;color:#2b2b2b;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f1ee;padding:24px 12px;" class="email-wrap">
    <tr>
      <td align="center" style="padding:0;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #ece7e2;" class="container">
          <!-- Header -->
          <tr>
            <td class="px py-header" style="background:#2f241d;padding:28px 32px;text-align:center;">
              @php
                $embeddedLogo = null;
                if (!empty($logoPath) && is_file($logoPath)) {
                    try { $embeddedLogo = $message->embed($logoPath); } catch (\Throwable $e) { $embeddedLogo = null; }
                }
              @endphp
              @if($embeddedLogo)
                <img src="{{ $embeddedLogo }}" alt="{{ $siteName }}" style="max-height:72px;max-width:220px;width:auto;height:auto;display:block;margin:0 auto;border:0;outline:none;text-decoration:none;">
              @elseif($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="max-height:72px;max-width:220px;width:auto;height:auto;display:block;margin:0 auto;border:0;outline:none;text-decoration:none;">
              @else
                <div style="font-size:28px;line-height:1.2;font-weight:700;letter-spacing:1px;color:#f7f2ee;">{{ $siteName }}</div>
              @endif
              <div style="margin-top:10px;font-size:12px;letter-spacing:1.6px;text-transform:uppercase;color:#d8c8bb;">Handcrafted Home &amp; Decor</div>
            </td>
          </tr>

          <!-- Status banner -->
          <tr>
            <td class="px" style="padding:28px 32px 8px 32px;">
              <div style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:#f8f3ef;color:{{ $accentColor }};font-size:12px;font-weight:700;letter-spacing:0.6px;text-transform:uppercase;border:1px solid #efe6df;">
                {{ $statusLabel }}
              </div>
              <h1 class="hero-title" style="margin:16px 0 10px 0;font-size:28px;line-height:1.25;color:#2b211c;font-weight:700;">{{ $headline }}</h1>
              <p style="margin:0;font-size:15px;line-height:1.7;color:#5a514b;">Hi {{ $order->customer_name }},</p>
              <p style="margin:10px 0 0 0;font-size:15px;line-height:1.7;color:#5a514b;">{{ $intro }}</p>
            </td>
          </tr>

          <!-- Order summary -->
          <tr>
            <td class="px" style="padding:20px 32px 0 32px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fbf8f6;border:1px solid #efe8e2;border-radius:10px;">
                <tr>
                  <td class="summary-cell stack-col" style="padding:18px 20px;width:50%;vertical-align:top;">
                    <div style="font-size:11px;letter-spacing:0.8px;text-transform:uppercase;color:#8a7a70;margin-bottom:6px;">Order Number</div>
                    <div style="font-size:16px;font-weight:700;color:#2f241d;word-break:break-word;">{{ $order->order_number }}</div>
                  </td>
                  <td class="summary-cell stack-col stack-col-pad" style="padding:18px 20px;width:50%;vertical-align:top;">
                    <div style="font-size:11px;letter-spacing:0.8px;text-transform:uppercase;color:#8a7a70;margin-bottom:6px;">Order Date</div>
                    <div style="font-size:15px;font-weight:600;color:#2f241d;">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                  </td>
                </tr>
                <tr>
                  <td class="summary-cell stack-col" style="padding:0 20px 18px 20px;width:50%;vertical-align:top;">
                    <div style="font-size:11px;letter-spacing:0.8px;text-transform:uppercase;color:#8a7a70;margin-bottom:6px;">Payment Status</div>
                    <div style="font-size:14px;font-weight:600;color:#2f241d;">{{ ucfirst($order->payment_status ?? 'unpaid') }}</div>
                  </td>
                  <td class="summary-cell stack-col stack-col-pad" style="padding:0 20px 18px 20px;width:50%;vertical-align:top;">
                    <div style="font-size:11px;letter-spacing:0.8px;text-transform:uppercase;color:#8a7a70;margin-bottom:6px;">Order Total</div>
                    <div style="font-size:16px;font-weight:700;color:#7a4a2e;">PKR {{ number_format((float)$order->total, 2) }}</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Items -->
          <tr>
            <td class="px" style="padding:24px 32px 0 32px;">
              <div style="font-size:16px;font-weight:700;color:#2b211c;margin-bottom:12px;">Order Details</div>
              <div style="width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="items-table" style="border-collapse:collapse;min-width:100%;">
                  <thead>
                    <tr>
                      <th align="left" style="padding:10px 8px;border-bottom:2px solid #efe8e2;font-size:12px;color:#7a6a60;text-transform:uppercase;letter-spacing:0.5px;">Product</th>
                      <th align="center" style="padding:10px 8px;border-bottom:2px solid #efe8e2;font-size:12px;color:#7a6a60;text-transform:uppercase;letter-spacing:0.5px;">Qty</th>
                      <th align="right" style="padding:10px 8px;border-bottom:2px solid #efe8e2;font-size:12px;color:#7a6a60;text-transform:uppercase;letter-spacing:0.5px;">Price</th>
                      <th align="right" style="padding:10px 8px;border-bottom:2px solid #efe8e2;font-size:12px;color:#7a6a60;text-transform:uppercase;letter-spacing:0.5px;">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($order->items as $item)
                    <tr>
                      <td style="padding:12px 8px;border-bottom:1px solid #f0eae5;font-size:14px;color:#3a332f;word-break:break-word;">{{ $item->product_name }}</td>
                      <td align="center" style="padding:12px 8px;border-bottom:1px solid #f0eae5;font-size:14px;color:#3a332f;">{{ $item->quantity }}</td>
                      <td align="right" style="padding:12px 8px;border-bottom:1px solid #f0eae5;font-size:14px;color:#3a332f;white-space:nowrap;">PKR {{ number_format((float)$item->price, 2) }}</td>
                      <td align="right" style="padding:12px 8px;border-bottom:1px solid #f0eae5;font-size:14px;color:#3a332f;font-weight:600;white-space:nowrap;">PKR {{ number_format((float)$item->total, 2) }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- Totals -->
          <tr>
            <td class="px" style="padding:14px 32px 0 32px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="padding:6px 0;font-size:14px;color:#6a615b;">Subtotal</td>
                  <td align="right" style="padding:6px 0;font-size:14px;color:#3a332f;white-space:nowrap;">PKR {{ number_format((float)$order->subtotal, 2) }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;font-size:14px;color:#6a615b;">Shipping{{ $order->shipping_method_name ? ' ('.e($order->shipping_method_name).')' : '' }}</td>
                  <td align="right" style="padding:6px 0;font-size:14px;color:#3a332f;white-space:nowrap;">PKR {{ number_format((float)$order->shipping_cost, 2) }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 0 0 0;font-size:16px;font-weight:700;color:#2b211c;border-top:2px solid #efe8e2;">Grand Total</td>
                  <td align="right" style="padding:10px 0 0 0;font-size:16px;font-weight:700;color:#7a4a2e;border-top:2px solid #efe8e2;white-space:nowrap;">PKR {{ number_format((float)$order->total, 2) }}</td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Delivery details -->
          <tr>
            <td class="px" style="padding:24px 32px 0 32px;">
              <div style="background:#fbf8f6;border:1px solid #efe8e2;border-radius:10px;padding:18px 20px;">
                <div style="font-size:13px;font-weight:700;color:#2b211c;margin-bottom:8px;">Delivery Address</div>
                <div style="font-size:14px;line-height:1.7;color:#5a514b;word-break:break-word;">
                  {{ $order->customer_name }}<br>
                  {{ $order->address ?? $order->address_line1 }}<br>
                  {{ collect([$order->city, $order->postal_code, $order->country])->filter()->implode(', ') }}<br>
                  Phone: {{ $order->phone }}
                </div>
              </div>
            </td>
          </tr>

          <!-- CTA -->
          <tr>
            <td class="px" style="padding:28px 32px 8px 32px;text-align:center;">
              <a href="{{ $ctaUrl }}" class="cta-btn" style="display:inline-block;background:{{ $accentColor }};color:#ffffff;text-decoration:none;padding:14px 30px;border-radius:8px;font-size:14px;font-weight:700;letter-spacing:0.3px;">{{ $ctaText }}</a>
            </td>
          </tr>

          <!-- Note -->
          <tr>
            <td class="px" style="padding:10px 32px 28px 32px;">
              @if($order->status === 'delivered')
                <p style="margin:0;font-size:14px;line-height:1.7;color:#5a514b;text-align:center;">
                  Thank you again for choosing {{ $siteName }}. Every piece is handmade with care, and we’re grateful to be part of your home.
                </p>
              @else
                <p style="margin:0;font-size:14px;line-height:1.7;color:#5a514b;text-align:center;">
                  If you need any help, simply reply to this email{{ $supportPhone ? ' or contact us at ' . $supportPhone : '' }}.
                </p>
              @endif
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="footer-pad" style="background:#f8f5f2;padding:22px 32px;border-top:1px solid #ece7e2;text-align:center;">
              <div style="font-size:14px;font-weight:700;color:#2f241d;margin-bottom:6px;">{{ $siteName }}</div>
              <div style="font-size:12px;line-height:1.7;color:#7a706a;word-break:break-word;">
                @if($siteAddress){{ $siteAddress }}<br>@endif
                @if($supportEmail)<a href="mailto:{{ $supportEmail }}" style="color:#7a4a2e;text-decoration:none;">{{ $supportEmail }}</a>@endif
                @if($supportPhone) <span style="color:#c9beb5;">&nbsp;|&nbsp;</span> <span style="white-space:nowrap;">{{ $supportPhone }}</span>@endif
              </div>
              <div style="margin-top:12px;font-size:11px;color:#9a9088;">
                &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
              </div>
            </td>
          </tr>
        </table>

        <div style="max-width:640px;margin-top:14px;font-size:11px;line-height:1.6;color:#8f8680;text-align:center;padding:0 10px;">
          This email was sent regarding your order {{ $order->order_number }}.
        </div>
      </td>
    </tr>
  </table>
</body>
</html>
