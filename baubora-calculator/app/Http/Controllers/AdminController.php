<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\CalculatorLead;
use App\Models\ServicePriceRange;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // Login form
    public function loginForm()
    {
        return view('admin.login');
    }
    
    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $admin = \App\Models\Admin::where('email', $request->email)->first();
        
        if ($admin && Hash::check($request->password, $admin->password)) {
            Session::put('admin_logged_in', true);
            Session::put('admin_name', $admin->name);
            return redirect('/admin/dashboard');
        }
        
        return back()->with('error', 'Diese Anmeldeinformationen stimmen nicht mit unseren Aufzeichnungen überein.');
    }
    
    // Logout
    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_name');
        return redirect('/admin/login');
    }
    
    // Dashboard
    public function dashboard()
    {
        $services = Service::all();
        $leads = CalculatorLead::orderBy('created_at', 'desc')->take(10)->get();
        $totalLeads = CalculatorLead::count();
        
        return view('admin.dashboard', compact('services', 'leads', 'totalLeads'));
    }
    
    // Menaxho shërbimet
    public function services()
    {
        $services = Service::all();
        return view('admin.services', compact('services'));
    }
    
    // Edit service
    public function editService($id)
    {
        $service = Service::findOrFail($id);
        return response()->json($service);
    }
    
    // Update service
    public function updateService(Request $request, $id)
    {
        try {
            $service = Service::findOrFail($id);
            
            $service->name = $request->name;
            $service->base_price_per_sqm = $request->base_price_per_sqm ?: null;
            $service->base_price_per_unit = $request->base_price_per_unit ?: null;
            $service->base_price_flat = $request->base_price_flat ?: null;
            $service->active = $request->active ? 1 : 0;
            $service->save();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Service updated successfully']);
            }
            
            return redirect('/admin/services')->with('success', 'Service updated successfully');
            
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect('/admin/services')->with('error', $e->getMessage());
        }
    }
    
    // Të gjitha lead-et
    public function leads()
    {
        $leads = CalculatorLead::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.leads', compact('leads'));
    }
    
    // Shiko lead
    public function showLead($id)
    {
        $lead = CalculatorLead::findOrFail($id);
        return view('admin.lead-detail', compact('lead'));
    }
    
    // Fshi lead
    public function deleteLead($id)
    {
        $lead = CalculatorLead::findOrFail($id);
        $lead->delete();
        
        return response()->json(['success' => true]);
    }
    
    // ========== PRICE RANGES METHODS ==========
    
    // Shfaq formularin për price ranges
    public function priceRanges($serviceId)
    {
        $service = Service::findOrFail($serviceId);
        $priceRanges = ServicePriceRange::where('service_id', $serviceId)
                        ->orderBy('from_value')
                        ->get();
        return view('admin.price-ranges', compact('service', 'priceRanges'));
    }
    
    // Shto rang të ri
    public function addPriceRange(Request $request, $serviceId)
    {
        $request->validate([
            'from_value' => 'required|integer|min:0',
            'to_value' => 'required|integer|gt:from_value',
            'unit_price' => 'required|numeric|min:0'
        ]);
        
        ServicePriceRange::create([
            'service_id' => $serviceId,
            'from_value' => $request->from_value,
            'to_value' => $request->to_value,
            'unit_price' => $request->unit_price
        ]);
        
        return redirect()->back()->with('success', 'Price range added successfully');
    }
    
    // Përditëso rang
    public function updatePriceRange(Request $request, $id)
    {
        $priceRange = ServicePriceRange::findOrFail($id);
        
        $priceRange->update([
            'from_value' => $request->from_value,
            'to_value' => $request->to_value,
            'unit_price' => $request->unit_price
        ]);
        
        return response()->json(['success' => true]);
    }
    
    // Fshi rang
    public function deletePriceRange($id)
    {
        $priceRange = ServicePriceRange::findOrFail($id);
        $priceRange->delete();
        
        return response()->json(['success' => true]);
    }
}