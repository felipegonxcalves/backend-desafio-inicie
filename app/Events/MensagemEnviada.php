<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MensagemEnviada implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $mensagem;
    public $destinatarioId;

    /**
     * Create a new event instance.
     */
    public function __construct($mensagem, $destinatarioId)
    {
        $this->mensagem = $mensagem;
        $this->destinatarioId = $destinatarioId;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('chat-' . $this->destinatarioId),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'mensagem.enviada';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'mensagem' => [
                'id' => $this->mensagem->id,
                'remetente_id' => $this->mensagem->remetente_id,
                'destinatario_id' => $this->mensagem->destinatario_id,
                'mensagem' => $this->mensagem->mensagem,
                'lida' => $this->mensagem->lida,
                'created_at' => $this->mensagem->created_at,
                'updated_at' => $this->mensagem->updated_at,
                'remetente_nome' => $this->mensagem->remetente_nome,
                'destinatario_nome' => $this->mensagem->destinatario_nome,
            ],
        ];
    }
}
