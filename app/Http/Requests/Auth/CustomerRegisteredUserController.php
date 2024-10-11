

namespace App\Http\Controllers\Requests\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerSignupRequest;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerRegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(CustomerSignupRequest $request)
    {
        $path = $request->file('valid_id') ? $request->file('valid_id')->store('valid_ids') : null;

        $customer = Customer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'valid_id_path' => $path,
        ]);

        event(new Registered($customer));

        auth()->login($customer);

        return redirect()->route('customer.dashboard');
    }
}
