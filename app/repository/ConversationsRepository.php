<?php 

namespace App\repository;

use App\Models\Message;
use Carbon\Carbon;

use Illuminate\Contracts\Database\Eloquent\Builder;

class ConversationsRepository {


    /**
     * @var Message
     */


    private $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }


    /**
     * Fonction permettant de récupérer tous les messages entre deux utilisateurs
     */
    public function getMessageFor (int $from, int $to) : Builder
    {
        return $this->message->newQuery()
        ->whereRaw("((from_id = $from AND to_id = $to) OR (from_id = $to AND to_id = $from))")
        ->orderBy('created_at', 'DESC'); // requete
    }

    /**
     * Fonction permettant de récupérer tous les messages non lu pour chaques conversations
     * On récupère un objet de type tableau array()
     */

    public function unredCount (int $userId) 
    {
        /**
         * répupère tout les message m'étant destinés
         * les grouper par personne ayant envoyé
         * sélectionner le nombre d'élement aui on été récupéré et les appellé count
         * Récupérer tout se qui est non 
         * créer un tableau associative contenant comme value le count et comme clé le from_id
         */
        return $this->message->newQuery()
        ->where('to_id', $userId)
        ->groupBy('from_id')
        ->selectRaw('from_id, COUNT(id) as count')
        ->whereRaw('read_at IS NULL')
        ->get()
        ->pluck('count', 'from_id'); // requete
    }

    
    /**
     * Fonction permettant de récupérer tous les messages non lu  entre moi et l'utilisateur ciblé et les marquer comme lu
     */

    public function readAllFrom (int $from, int $to)
    {
        return $this->message->where('from_id', $from)->where('to_id', $to)
        ->update(['read_at' => Carbon::now()]); // requete
    }

}


