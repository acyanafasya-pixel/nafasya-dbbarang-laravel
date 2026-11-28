<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $judul;
    public $tanggal;
    public $deskripsi;

    public function __construct($judul, $tanggal, $deskripsi)
    {
        $this->judul = $judul;
        $this->tanggal = $tanggal;
        $this->deskripsi = $deskripsi;
    }

    public function render()
    {
        return view('components.card');
    }
}