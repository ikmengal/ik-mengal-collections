<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $statusLabel;
    public string $headline;
    public string $intro;
    public string $ctaUrl;
    public string $ctaText;
    public ?string $logoUrl;
    public ?string $logoPath = null;
    public string $siteName;
    public string $supportEmail;
    public ?string $supportPhone;
    public ?string $siteAddress;
    public string $accentColor;

    public function __construct(public Order $order, public string $eventType = 'status_updated')
    {
        $this->order->loadMissing('items');
        $status = $order->status;
        $this->statusLabel = $order->status_label ?? ucfirst(str_replace('_', ' ', $status));

        $siteName = (string) SiteSetting::get('site_name', '');
        $this->siteName = $siteName !== '' ? $siteName : 'IK MENGAL';
        $this->supportEmail = (string) (SiteSetting::get('contact_email') ?: SiteSetting::get('email') ?: config('mail.from.address', ''));
        $this->supportPhone = SiteSetting::get('contact_phone') ?: SiteSetting::get('phone');
        $this->siteAddress = SiteSetting::get('contact_address') ?: SiteSetting::get('address');

        $logo = SiteSetting::get('logo_dark') ?: SiteSetting::get('dark_logo') ?: SiteSetting::get('logo');
        $this->logoUrl = $logo ? url($logo) : null;
        $this->logoPath = null;
        if ($logo) {
            $normalized = ltrim((string) $logo, '/');
            $candidates = [
                public_path($normalized),
                public_path('storage/' . ltrim(str_replace('/storage/', '', '/' . $normalized), '/')),
                storage_path('app/public/' . ltrim(str_replace('/storage/', '', '/' . $normalized), '/')),
            ];
            foreach ($candidates as $candidate) {
                if (is_file($candidate)) { $this->logoPath = $candidate; break; }
            }
        }

        $this->accentColor = match ($status) {
            'delivered' => '#16a34a',
            'cancelled' => '#dc2626',
            'shipped' => '#2563eb',
            'processing', 'confirmed' => '#d97706',
            default => '#7a4a2e',
        };

        if ($eventType === 'placed') {
            $this->headline = 'Order Confirmed';
            $this->intro = 'Thank you for shopping with ' . $this->siteName . '. We have received your order and it is now being processed.';
            $this->ctaText = 'Track Your Order';
            $this->accentColor = '#7a4a2e';
        } elseif ($status === 'delivered') {
            $this->headline = 'Delivered — Thank You!';
            $this->intro = 'Your order has been delivered. Thank you for choosing ' . $this->siteName . '. We hope you love your handmade piece — your support truly means a lot to our artisans.';
            $this->ctaText = 'Visit Our Store';
        } elseif ($status === 'shipped') {
            $this->headline = 'Your Order Is On The Way';
            $this->intro = 'Good news! Your order has been shipped and is on its way to you.';
            $this->ctaText = 'Track Your Order';
        } elseif ($status === 'cancelled') {
            $this->headline = 'Order Cancelled';
            $this->intro = 'Your order has been cancelled. If you have any questions or need help, our team is here for you.';
            $this->ctaText = 'Contact Us';
        } elseif ($status === 'confirmed' || $status === 'processing') {
            $this->headline = 'Your Order Is Being Prepared';
            $this->intro = 'Your order has been confirmed and is being prepared with care.';
            $this->ctaText = 'Track Your Order';
        } else {
            $this->headline = 'Order Status Update';
            $this->intro = 'There is an update on your ' . $this->siteName . ' order.';
            $this->ctaText = 'Track Your Order';
        }

        $this->ctaUrl = ($status === 'delivered' && $eventType !== 'placed')
            ? url('/')
            : url('/track-order?order=' . urlencode($order->order_number) . '&email=' . urlencode((string) $order->email));

        if ($status === 'cancelled') {
            $this->ctaUrl = url('/contact');
        }
    }

    public function envelope(): Envelope
    {
        $subject = $this->eventType === 'placed'
            ? 'Order Confirmed - ' . $this->order->order_number . ' | ' . $this->siteName
            : (($this->order->status === 'delivered')
                ? 'Thank You! Your Order Was Delivered - ' . $this->order->order_number . ' | ' . $this->siteName
                : 'Order Update (' . $this->statusLabel . ') - ' . $this->order->order_number . ' | ' . $this->siteName);

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.orders.status');
    }

    public function attachments(): array
    {
        return [];
    }
}
