namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalEvents = Event::count();
        $totalRegistrations = Registration::count();
        $recentRegistrations = Registration::with(['user', 'event'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('totalEvents', 'totalRegistrations', 'recentRegistrations'));
    }
}