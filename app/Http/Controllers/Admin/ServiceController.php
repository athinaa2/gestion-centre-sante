<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index', ['items' => Service::orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new Service);
    }

    public function store(ServiceRequest $request)
    {
        Service::create($request->validated());

        return to_route('admin.services.index')->with('success', 'Service ajouté.');
    }

    public function edit(Service $service)
    {
        return $this->form($service);
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        return to_route('admin.services.index')->with('success', 'Service modifié.');
    }

    public function destroy(Service $service)
    {
        if ($service->rooms()->exists() || $service->nurses()->exists()) {
            return back()->withErrors(['name' => 'Service utilisé par une salle ou un infirmier : suppression impossible.']);
        }

        $service->delete();

        return to_route('admin.services.index')->with('success', 'Service supprimé.');
    }

    private function form(Service $service)
    {
        return view('admin.services.form', [
            'service' => $service,
        ]);
    }
}
