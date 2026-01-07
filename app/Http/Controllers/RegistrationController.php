namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        // 1. Vérifier si l'utilisateur est déjà inscrit
        $alreadyRegistered = Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        // 2. Vérifier s'il reste des places (Quota)
        if ($event->remaining_places <= 0) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }

        // 3. Créer l'inscription
        Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Votre inscription a été enregistrée !');
    }

    public function destroy(Event $event)
    {
        // Supprimer l'inscription de l'utilisateur connecté pour cet événement
        Registration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->delete();

        return back()->with('success', 'Vous vous êtes désinscrit de l\'événement.');
    }
}