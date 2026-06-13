<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'sbd',
        'toan',
        'ngu_van',
        'ngoai_ngu',
        'vat_li',
        'hoa_hoc',
        'sinh_hoc',
        'lich_su',
        'dia_li',
        'gdcd',
        'ma_ngoai_ngu',
    ];

    protected function casts(): array
    {
        return [
            'toan' => 'float',
            'ngu_van' => 'float',
            'ngoai_ngu' => 'float',
            'vat_li' => 'float',
            'hoa_hoc' => 'float',
            'sinh_hoc' => 'float',
            'lich_su' => 'float',
            'dia_li' => 'float',
            'gdcd' => 'float',
        ];
    }

    public function groupAScore(): ?float
    {
        if ($this->toan === null || $this->vat_li === null || $this->hoa_hoc === null) {
            return null;
        }

        return round($this->toan + $this->vat_li + $this->hoa_hoc, 2);
    }
}
