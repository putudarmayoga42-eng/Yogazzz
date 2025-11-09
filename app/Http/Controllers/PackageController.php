<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PackageController extends Controller
{
public function showClusters()
{
    return view('pages.clusters');
}

public function showPackages($cluster)
{
    $packages = \App\Models\Package::where('cluster', $cluster)->get();
    return view('pages.packages', compact('packages', 'cluster'));
}
}
