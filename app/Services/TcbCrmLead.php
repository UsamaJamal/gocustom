<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Sends the website's quote and contact inquiries to the TCB CRM as leads.
 *
 * It never gets in the customer's way: the lead is posted after the page has
 * been answered, with a short timeout, and a failure is only written to the log.
 * Settings are in config/services.php ('tcb_crm'); it is switched off while
 * TCB_CRM_API_KEY is empty in .env.
 */
class TcbCrmLead
{
    /** A quote request: the validated fields of FormSubmitController::submitQuote. */
    public static function quote(array $data)
    {
        $get = function ($key) use ($data) {
            return isset($data[$key]) && !is_array($data[$key]) ? trim((string) $data[$key]) : '';
        };

        // Copy the uploaded artwork to a public folder so the CRM lead can show/download the real file.
        $artworkUrl = self::storeArtwork($data);

        self::send([
            'name' => $get('name'),
            'email' => $get('email'),
            'phone' => $get('phone'),
            'product_name' => $get('box_style') ?: 'Custom Quote',
            'quantity' => $get('quantity'),
            'length' => $get('length'),
            'width' => $get('width'),
            'height' => $get('depth'),
            'unit' => $get('units'),
            'stock' => $get('material') ?: $get('paper_stock'),
            'color' => $get('color'),
            'coating' => $get('paper_coating'),
            'message' => $get('message'),
            'subject' => 'Quote Request - Go Custom Boxes',
            'file_url' => $artworkUrl,
            'details' => [
                'Paper stock' => $get('material') ? $get('paper_stock') : '',
                'CAD sample' => $get('cad_sample'),
                'Turnaround' => $get('turn_around_time'),
                'Company' => $get('company_name'),
                'Website' => $get('website'),
                'Address' => $get('physical_address'),
                'Artwork file' => $get('quote_file_name'),
                'Form' => $get('source_form') ?: $get('form_source'),
                'Page' => $get('source_page'),
                'Reference' => $get('quote_ref'),
            ],
        ]);
    }

    /**
     * Copy an uploaded artwork file (saved by the form controller) under the public web root and return
     * its full URL, or null. Never throws - a failure just means the lead carries the file name only.
     */
    private static function storeArtwork(array $data)
    {
        try {
            $rel = isset($data['quote_file_path']) ? ltrim(trim((string) $data['quote_file_path']), '/') : '';
            if ($rel === '') {
                return null;
            }
            $src = null;
            foreach ([storage_path('app/' . $rel), storage_path('app/public/' . $rel)] as $cand) {
                if (is_file($cand)) { $src = $cand; break; }
            }
            if ($src === null) {
                return null;
            }
            $dir = public_path('crm_artwork');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (!is_dir($dir) || !is_writable($dir)) {
                Log::warning('TCB CRM artwork folder is not writable: ' . $dir);
                return null;
            }
            $origName = isset($data['quote_file_name']) ? (string) $data['quote_file_name'] : $rel;
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'pdf', 'ai', 'eps', 'psd', 'svg', 'tif', 'tiff'];
            if ($ext === '' || !in_array($ext, $allowed, true)) {
                $ext = 'dat';
            }
            $name = 'aw_' . date('Ymd_His') . '_' . substr(md5(uniqid('', true)), 0, 10) . '.' . $ext;
            if (!@copy($src, $dir . '/' . $name)) {
                return null;
            }
            return rtrim((string) config('app.url'), '/') . '/crm_artwork/' . $name;
        } catch (\Throwable $e) {
            Log::warning('TCB CRM artwork could not be stored: ' . $e->getMessage());
            return null;
        }
    }

    /** A Contact Us message: the validated fields of FormSubmitController::submitContact. */
    public static function contact(array $data)
    {
        $get = function ($key) use ($data) {
            return isset($data[$key]) && !is_array($data[$key]) ? trim((string) $data[$key]) : '';
        };

        self::send([
            'name' => $get('name'),
            'email' => $get('email'),
            'phone' => $get('phone'),
            'product_name' => 'Contact Us Inquiry',
            'message' => $get('message'),
            'subject' => 'Contact Us - Go Custom Boxes',
            'details' => [
                'Subject' => $get('subject'),
                'Reference' => $get('contact_ref'),
            ],
        ]);
    }

    /**
     * Queue one lead for the CRM. Keys: name, email, phone, product_name, quantity,
     * length, width, height, unit, stock, color, coating, message, subject and
     * 'details' (label => value lines that are added under the message).
     */
    public static function send(array $lead)
    {
        try {
            $payload = self::payload($lead);
            if ($payload === null) {
                return;
            }
            app()->terminating(function () use ($payload) {
                self::post($payload);
            });
        } catch (\Throwable $e) {
            Log::error('TCB CRM lead could not be prepared: ' . $e->getMessage());
        }
    }

    /** The request body for the CRM, or null when there is nothing to send. */
    public static function payload(array $lead)
    {
        if (!config('services.tcb_crm.key') || !config('services.tcb_crm.url')) {
            return null;
        }

        $email = self::text(isset($lead['email']) ? $lead['email'] : null, 255);
        if ($email === null || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null; // the CRM needs an email address to open a lead
        }

        $details = isset($lead['details']) && is_array($lead['details']) ? $lead['details'] : [];

        // The CRM stores size and quantity as numbers; anything else stays readable in the message.
        $size = [];
        foreach (['length', 'width', 'height'] as $side) {
            $value = self::text(isset($lead[$side]) ? $lead[$side] : null, 60);
            $size[$side] = ($value !== null && is_numeric($value)) ? $value + 0 : null;
            if ($value !== null && $size[$side] === null) {
                $details[ucfirst($side)] = $value;
            }
        }
        $quantity = self::text(isset($lead['quantity']) ? $lead['quantity'] : null, 60);
        $digits = $quantity === null ? '' : str_replace([',', ' '], '', $quantity);
        $count = (ctype_digit($digits) && strlen($digits) <= 9 && (int) $digits >= 1) ? (int) $digits : null;
        if ($quantity !== null && $count === null) {
            $details['Quantity'] = $quantity;
        }

        $lines = [];
        foreach ($details as $label => $value) {
            $value = self::text($value, 500);
            if ($value !== null) {
                $lines[] = $label . ': ' . $value;
            }
        }
        $message = trim((string) self::text(isset($lead['message']) ? $lead['message'] : null, 8000));
        if ($lines) {
            $message = trim($message . "\n\n" . implode("\n", $lines));
        }

        $payload = [
            'name' => self::text(isset($lead['name']) ? $lead['name'] : null, 255) ?: 'Customer',
            'email' => $email,
            'phone' => self::text(isset($lead['phone']) ? $lead['phone'] : null, 50),
            'product_name' => self::text(isset($lead['product_name']) ? $lead['product_name'] : null, 255),
            'quantity' => $count,
            'length' => $size['length'],
            'width' => $size['width'],
            'height' => $size['height'],
            'unit' => self::text(isset($lead['unit']) ? $lead['unit'] : null, 30),
            'stock' => self::text(isset($lead['stock']) ? $lead['stock'] : null, 255),
            'color' => self::text(isset($lead['color']) ? $lead['color'] : null, 255),
            'coating' => self::text(isset($lead['coating']) ? $lead['coating'] : null, 255),
            'file_url' => self::text(isset($lead['file_url']) ? $lead['file_url'] : null, 2048),
            'message' => $message !== '' ? mb_substr($message, 0, 10000) : null,
            'subject' => self::text(isset($lead['subject']) ? $lead['subject'] : null, 255),
            'website' => self::text(config('services.tcb_crm.website'), 255),
            'source' => self::text(config('services.tcb_crm.source'), 50),
            'status' => 'New',
        ];

        return array_filter($payload, function ($value) {
            return $value !== null && $value !== '';
        });
    }

    /** Post the lead. Runs after the customer already has their answer. */
    public static function post(array $payload)
    {
        try {
            // Let the browser go first where the server allows it.
            if (function_exists('litespeed_finish_request')) {
                @litespeed_finish_request();
            } elseif (function_exists('fastcgi_finish_request')) {
                @fastcgi_finish_request();
            }

            $url = rtrim((string) config('services.tcb_crm.url'), '/') . '/api/crm/leads';
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'Authorization: Bearer ' . config('services.tcb_crm.key'),
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT => 6,
            ]);
            curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($status < 200 || $status >= 300) {
                Log::warning('TCB CRM did not take the website lead.', ['status' => $status, 'error' => $error]);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::error('TCB CRM could not be reached: ' . $e->getMessage());
            return false;
        }
    }

    /** A trimmed single value, or null when it is empty or not text. */
    private static function text($value, $max)
    {
        if ($value === null || is_array($value) || is_object($value)) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : mb_substr($value, 0, $max);
    }
}
