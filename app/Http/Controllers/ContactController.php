namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
public function submitInquiry(Request $request)
{
// Validating standard text entry fields and data matrices
$validatedData = $request->validate([
'inquiry_type' => 'required|in:fleet_quote,customs_consultation',
'client_name' => 'required|string|max:255',
'contact_node' => 'required|string',
'message_copy' => 'required|string',
]);

// Logic here to dispatch emails based on selected operational paths:
// - Sor Yim Fleet Queries path to: yongkong9@gmail.com
// - Harmony Customs Clearances path to: sophunoun.harmony@outlook.com

return back()->with('status', 'Inquiry vector processed successfully and routed to target division.');
}
}