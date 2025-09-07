<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Notifications;
use App\Notifications\MessageReceived;
use App\repository\ConversationsRepository;
use Carbon\Carbon;
use GuzzleHttp\Psr7\Query;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\Cast\String_;
use Illuminate\View\View;


class ConversationsController extends Controller
{

    /**
     * @var r
     */
    
    private $r;

    public function __construct(ConversationsRepository $conversationsRepository)
    {
        $this->r = $conversationsRepository;
    }

    public function index () {
        /**
         * je récupère la liste des utilisateurs comme des conversations
         * récupère la fonction permettant de récupérer tous les messages non lu pour chaques conversations
         * pour chaques conversations : 
         * - si il existe une clé from_id qui correspond a l'utilisateur ciblé, tu lui passe la valeur corrspondante
         * - sinon, tu lui passe un 0
        */
        $users = User::select('name', 'id')
        ->where('id', '!=', request()->user()->id)
        ->get();
        $unread = $this->r->unredCount(request()->user()->id);
        foreach ($users as $conversation) {
            if(isset($unread[$conversation->id])) {
                $conversation->unread = $unread[$conversation->id];
            }else {
                $conversation->unread = 0;
            }
        }
        return view('conversations.index', compact('users'));
    }

    public function show (User $user) {

        /**
         * Verifier si l'utilisateur essaye de s'envoyer un message à lui meme
         */
        if($user->id == request()->user()->id) {
            abort(404);
        }

        /**
         * Merques messages comme lu quand on y accède
         */
        $this->r->readAllFrom($user->id, request()->user()->id);

        /**
         * je récupère la liste des utilisateurs comme des conversations
         * récupère la fonction permettant de récupérer tous les messages non lu pour chaques conversations
         * pour chaques conversations :
         * - si il existe une clé from_id qui correspond a l'utilisateur ciblé, tu lui passe la valeur corrspondante
         * - sinon, tu lui passe un 0
         */

        $users = User::select('name', 'id')
        ->where('id', '!=', request()->user()->id)
        ->get();

        $unread = $this->r->unredCount(request()->user()->id);

        foreach ($users as $conversation) {
            if(isset($unread[$conversation->id])) {
                $conversation->unread = $unread[$conversation->id];
            }else {
                $conversation->unread = 0;
            }
        }

       $messages = $this->r->getMessageFor(request()->user()->id, $user->id)->paginate('5');

        return view('conversations/show', [
            'users' => $users,
            'user' => $user,
            'messages' => $messages
        ]);
    }


  

    public function store (User $user, Request $request) {

        $request->validate([
            'content' => 'required|String'
        ],
        [
            'content.required' => 'Le contenu est obligatoire'
        ]);

        $message = Message::create([
            'content' => $request->content,
            'from_id' => request()->user()->id,
            'to_id' => $user->id,
            'created_at' => Carbon::now()
        ]);

        /**
         * Envoyer une notification via email au destinataire du message 
         */
        $user->notify(new MessageReceived($message));

        return back();
    }
}
