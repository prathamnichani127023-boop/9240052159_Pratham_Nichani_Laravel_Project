<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index(Request $r)
    {
        $customers = User::where('role', 'user')->withCount('bookings')
            ->when($r->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%' . $r->q . '%')
                ->orWhere('email', 'like', '%' . $r->q . '%')
                ->orWhere('phone', 'like', '%' . $r->q . '%')))
            ->latest()->paginate(10)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function create() { return view('admin.customers.create'); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email',
            'phone'    => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'password' => 'required|string|min:8|confirmed',
        ]);
        User::create([
            'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
            'password' => Hash::make($data['password']), 'role' => 'user',
        ]);
        return redirect()->route('admin.customers.index')->with('success', 'Customer added.');
    }

    public function edit(User $customer) { abort_if($customer->isAdmin(), 404); return view('admin.customers.edit', compact('customer')); }

    public function update(Request $r, User $customer)
    {
        abort_if($customer->isAdmin(), 404);
        $customer->update($r->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $customer->id,
            'phone' => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
        ]));
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(User $customer)
    {
        abort_if($customer->isAdmin(), 404);
        if ($customer->bookings()->exists()) {
            return back()->with('error', 'Cannot delete a customer who has bookings.');
        }
        $customer->delete();
        return back()->with('success', 'Customer deleted.');
    }
}
