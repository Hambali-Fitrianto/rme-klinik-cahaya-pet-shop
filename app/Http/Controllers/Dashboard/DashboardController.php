<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use App\Models\Rajal;
use App\Models\Ranap;
use App\Models\ObatTindakan;

class DashboardController extends Controller
{
    private $title;
    private $menu;
    private $submenu;
    public function __construct()
    {
        $this->title = 'Dashboard';
        $this->menu = '';
        $this->submenu = '';
        $this->middleware('auth');
    }

    public function main()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['submenu'] = $this->submenu;

        $data['jumlah_pasien_rajal'] = Rajal::count();
        // $data['jumlah_pasien_ranap'] = Ranap::count();
        $data['jumlah_obat_tindakan'] = ObatTindakan::count();

        return view('dashboard.main', $data);
    }
}
