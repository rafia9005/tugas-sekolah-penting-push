<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensors extends Model
{
    use HasFactory;

    public $suhu;
    public $kelembapan;

    public function __construct($suhu, $kelembapan)
    {
        $this->suhu = $suhu;
        $this->kelembapan = $kelembapan;
    }

    public function statusSuhu()
    {
        if ($this->suhu < 17) {
            return "Sangat Dingin";
        } elseif ($this->suhu <= 19) {
            return "Dingin";
        } elseif ($this->suhu <= 22) {
            return "Normal";
        } else {
            return "Panas";
        }
    }

    public function statusKelembapan()
    {
        if ($this->kelembapan > 70) {
            return "Lembab";
        } elseif ($this->kelembapan < 40) {
            return "Kering";
        } else {
            return "Normal";
        }
    }

    public function statusLingkungan()
    {
        if ($this->suhu >= 20 && $this->suhu <= 30 && $this->kelembapan >= 40 && $this->kelembapan <= 70) {
            return "Nyaman";
        } else {
            return "Tidak Nyaman";
        }
    }
    protected $fillable = ['suhu', 'kelembapan'];
}
