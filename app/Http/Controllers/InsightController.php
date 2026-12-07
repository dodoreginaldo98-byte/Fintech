<?php

namespace App\Http\Controllers;

use App\Services\InsightService;

class InsightController extends Controller
{
    public function __construct(protected InsightService $insightService) {}

    public function index()
    {
        $hasil       = $this->insightService->kumpulkanSemuaInsight();
        $tahunAjaran = $hasil['tahun_ajaran'];
        $insights    = $hasil['insights'];

        return view('laporan.insight', compact('tahunAjaran', 'insights'));
    }
}