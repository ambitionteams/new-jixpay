<?php

namespace App\Support;

use App\Mail\Notice;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\User;

/** Every email the site sends, in one place. All go out through the SMTP account set in Admin → Settings. */
class Notify
{
    public static function welcome(User $user): void
    {
        Mailer::send($user->email, new Notice(
            subjectLine: 'Welcome to '.setting('site_name'),
            heading: 'Welcome, '.$user->name.'!',
            lines: [
                'Your '.($user->isBusiness() ? 'business' : 'personal').' account is ready. You can now buy plans, pay securely online and download GST invoices from your dashboard.',
                'Need help choosing a plan? Just reply to this email.',
            ],
            actionText: 'Go to my dashboard',
            actionUrl: url('/dashboard'),
            replyToAddress: setting('support_email') ?: null,
        ));
    }

    public static function orderPaid(Order $order): void
    {
        $topup = $order->isTopup();
        $rows = [
            'Invoice number' => $order->invoice_number ?: '—',
            'Order number' => $order->number,
            'Plan' => $order->item_name.' ('.$order->cycleLabel().')',
            'Amount paid' => money($order->total, $order->currency),
            'Paid via' => ($order->gateway === 'wallet' ? 'Wallet balance' : ucfirst((string) $order->gateway)).' · '.($order->gateway_payment_id ?: '—'),
            'Paid on' => optional($order->paid_at)->format('d M Y, h:i A'),
        ];
        if ($order->service_ends_at) {
            $rows['Valid until'] = $order->service_ends_at->format('d M Y');
        }

        Mailer::send($order->billing['email'] ?? $order->user?->email, new Notice(
            subjectLine: ($topup ? 'Wallet recharged — invoice ' : 'Payment received — invoice ').($order->invoice_number ?: $order->number),
            heading: $topup ? 'Your wallet has been recharged' : 'Thank you, your payment is confirmed',
            lines: $topup ? [
                money($order->subtotal, $order->currency).' has been added to your wallet. New balance: '.money(\App\Support\Wallet::balance($order->user->fresh(), $order->currency), $order->currency).'.',
                'Plans bought with wallet balance carry no further GST, because GST was charged on this recharge. Your tax invoice is ready to download.',
            ] : [
                'We have received your payment for '.$order->item_name.'. Your tax invoice is ready to download.',
                'Our onboarding team will contact you within one business day to get you set up.',
            ],
            rows: $rows,
            actionText: 'View order & invoice',
            actionUrl: url('/orders/'.$order->number),
            replyToAddress: setting('support_email') ?: null,
        ));

        Mailer::admin(new Notice(
            subjectLine: ($topup ? 'Wallet recharge: ' : 'New payment: ').money($order->total, $order->currency).' — '.$order->number,
            heading: $topup ? 'Wallet recharged' : 'New paid order',
            lines: [($order->billing['name'] ?? 'A customer').' paid for '.$order->item_name.'.'],
            rows: $rows + [
                'Customer' => trim(($order->billing['name'] ?? '').' · '.($order->billing['email'] ?? '')),
                'Phone' => $order->billing['phone'] ?? '—',
                'Company / GSTIN' => trim(($order->billing['company'] ?? '—').' · '.($order->billing['gstin'] ?? '—')),
            ],
            actionText: 'Open in admin',
            actionUrl: admin_url('orders/'.$order->number),
        ));
    }

    public static function enquiry(Enquiry $enquiry): void
    {
        Mailer::admin(new Notice(
            subjectLine: 'New enquiry from '.$enquiry->name,
            heading: 'New website enquiry',
            lines: [(string) $enquiry->message],
            rows: array_filter([
                'Name' => $enquiry->name,
                'Email' => $enquiry->email,
                'Phone' => $enquiry->phone,
                'Company' => $enquiry->company,
                'Interested in' => $enquiry->interest,
                'Budget' => $enquiry->budget,
            ]),
            actionText: 'Open in admin',
            actionUrl: admin_url('enquiries/'.$enquiry->id),
            replyToAddress: $enquiry->email,
        ));

        Mailer::send($enquiry->email, new Notice(
            subjectLine: 'We received your message — '.setting('site_name'),
            heading: 'Thanks for getting in touch, '.$enquiry->name,
            lines: [
                'We have received your enquiry and a member of our team will reply within one business day.',
                'If it is urgent, call us'.(setting('support_phone') ? ' on '.setting('support_phone') : '').' during '.setting('business_hours').'.',
            ],
            replyToAddress: setting('support_email') ?: null,
        ));
    }

    public static function passwordReset(User $user, string $token): Notice
    {
        return (new Notice(
            subjectLine: 'Reset your '.setting('site_name').' password',
            heading: 'Reset your password',
            lines: [
                'We received a request to reset the password for '.$user->email.'.',
                'This link expires in '.config('auth.passwords.users.expire', 60).' minutes. If you did not ask for it, you can ignore this email; your password will not change.',
            ],
            actionText: 'Set a new password',
            actionUrl: url(route('password.reset', ['token' => $token, 'email' => $user->email], false)),
        ))->to($user->email);
    }
}
