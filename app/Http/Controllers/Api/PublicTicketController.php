<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use Illuminate\Http\JsonResponse;

class PublicTicketController extends Controller
{
    public function __construct(
        private readonly TicketWorkflowService $workflowService
    ) {}


    public function store(StoreTicketRequest $request): JsonResponse // Uso de nuestro Form Request para validar la solicitud
    {
        $ticket = $this->workflowService->createPublicTicket($request->validated()); // Crear ticket usando el servicio 

        return (new TicketResource($ticket))  
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $tracking_code): TicketResource // Consulta pública del ticket por código de seguimiento
    {
        $ticket = Ticket::query()
            ->byTrackingCode($tracking_code)
            ->with(['category', 'history'])
            ->firstOrFail();

        return new TicketResource($ticket);  
    }
}