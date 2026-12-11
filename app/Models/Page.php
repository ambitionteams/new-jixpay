<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'summary', 'body'];

    /** Policy bodies may use {company}, {legal_name}, {email}, {phone}, {address}, {website}, {gstin}, {jurisdiction}. */
    public function renderedBody(): string
    {
        $map = [];
        foreach (['company' => 'site_name', 'legal_name' => 'legal_name', 'email' => 'support_email', 'phone' => 'support_phone',
            'address' => 'address', 'gstin' => 'gstin', 'jurisdiction' => 'jurisdiction'] as $token => $key) {
            $map['{'.$token.'}'] = e((string) setting($key, ''));
        }
        $map['{website}'] = e(url('/'));

        return strtr($this->body, $map);
    }
}
