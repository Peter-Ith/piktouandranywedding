<?php

namespace App\Imports;

use App\Models\Guest;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuestsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Guest([
            'guest_id'       => $row['guest_id'] ?? null,
            'name'           => $row['name'] ?? null,
            'payment_method' => $row['payment_method'] ?? null,
            'currency'       => $row['currency'] ?? null,
            'amount'         => isset($row['amount']) ?? null ? (float) $row['amount'] : null,
        ]);
    }
}
