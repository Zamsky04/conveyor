<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuoteWaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Sanitasi & normalisasi input SEBELUM validasi.
     * Gunakan parent::validationData() agar kompatibel dengan signature Laravel.
     * (Public, tanpa type-hint return untuk menghindari mismatch antar versi).
     */
    public function validationData()
    {
        // ambil semua payload (setara $this->all())
        $raw = parent::validationData();

        $data = [];
        $data['name']  = trim(strip_tags((string) ($raw['name']  ?? '')));
        $data['email'] = trim((string) ($raw['email'] ?? ''));
        $data['phone'] = $this->normalizeIdPhone((string) ($raw['phone'] ?? ''));
        $data['notes'] = (isset($raw['notes']) && $raw['notes'] !== '')
            ? trim(strip_tags((string) $raw['notes']))
            : null;
        $data['company']  = isset($raw['company']) ? trim(strip_tags((string)$raw['company'])) : '';
        $data['product']  = isset($raw['product']) ? trim(strip_tags((string)$raw['product'])) : null;
        $data['page_url'] = isset($raw['page_url']) ? (string)$raw['page_url'] : null;


        // default qty = 1 bila kosong/invalid
        $qty = (int) ($raw['qty'] ?? 1);
        $data['qty'] = $qty > 0 ? $qty : 1;

        // anti-spam
        $data['company']         = $raw['company']         ?? null; // honeypot
        $data['form_started_at'] = (int) ($raw['form_started_at'] ?? 0); // time trap

        return $data;
    }

    public function rules(): array
    {
        return [
            'company'         => ['required','string','min:2','max:160'],
            'name'            => ['required','string','min:3','max:120'],
            'email'           => ['required','email:rfc,dns','max:190'],
            'phone'           => ['required','string','max:30'],
            'qty'             => ['required','integer','min:1','max:1000000'],
            'notes'           => ['nullable','string','max:2000'],
            'product'  => ['nullable','string','max:160'],
            'page_url' => ['nullable','url','max:2000'],


            // anti-spam
            'hp_field'        => ['nullable','prohibited'],
            'form_started_at' => ['required','integer'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            // minimal 3 detik sejak form ditampilkan
            $started = (int) (($this->validationData()['form_started_at'] ?? 0));
            if (now()->timestamp - $started < 3) {
                $v->errors()->add('form', 'Pengiriman terlalu cepat. Coba lagi.');
            }
        });
    }

    /** Normalisasi nomor HP Indonesia → 62XXXXXXXX (tanpa +) */
    private function normalizeIdPhone(string $raw): string
    {
        $s = preg_replace('/[^0-9+]/', '', $raw) ?? '';
        if ($s === '') return $s;

        if (str_starts_with($s, '+')) {
            $s = substr($s, 1);         // +62812… → 62812…
        } elseif (str_starts_with($s, '0')) {
            $s = '62'.substr($s, 1);    // 0812… → 62812…
        }
        // bila sudah 62… biarkan
        return $s;
    }

    public function messages(): array
    {
        return [
            'company.prohibited'       => 'Pengiriman tidak valid.',
            'form_started_at.required' => 'Terjadi masalah. Muat ulang halaman.',
        ];
    }
}
