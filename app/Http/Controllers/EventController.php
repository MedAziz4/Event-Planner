namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // Public : Liste des événements avec recherche et filtre
    public function index(Request $request)
    {
        $query = Event::where('status', 'actif');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $events = $query->with('category')->paginate(9);
        return view('events.index', compact('events'));
    }

    // Public : Détails d'un événement
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // Admin : Formulaire de création
    public function create()
    {
        $categories = Category::all();
        return view('admin.events.create', compact('categories'));
    }

    // Admin : Enregistrement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'place' => 'required',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_free'] = $request->price > 0 ? false : true;

        Event::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Événement créé !');
    }
}