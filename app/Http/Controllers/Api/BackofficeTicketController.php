<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListTicketsRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Http\Resources\BackofficeTicketResource;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BackofficeTicketController extends Controller
{
    public function __construct(
        private readonly TicketWorkflowService $workflowService
    ) {}

    public function index(ListTicketsRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $perPage = $filters['per_page'] ?? 15;

        $tickets = Ticket::query()
            ->with(['client', 'category', 'assignee'])
            ->search($filters['search'] ?? null)
            ->byStatus($filters['status'] ?? null)
            ->byCategory($filters['category_id'] ?? null)
            ->latest()
            ->paginate($perPage);

        return BackofficeTicketResource::collection($tickets);
    }

    public function start(int $id, Request $request): BackofficeTicketResource
    {
        $ticket = Ticket::query()->findOrFail($id);

        $updated = $this->workflowService->transitionStatus(
            $ticket,
            Ticket::STATUS_EN_PROCESO,
            $request->user(),
            'Ticket tomado en atención.'
        );

        return new BackofficeTicketResource($updated);
    }

    public function resolve(int $id, UpdateTicketStatusRequest $request): BackofficeTicketResource
    {
        $ticket = Ticket::query()->findOrFail($id);
        $data = $request->validated();

        $updated = $this->workflowService->transitionStatus(
            $ticket,
            Ticket::STATUS_RESUELTA,
            $request->user(),
            $data['note']
        );

        return new BackofficeTicketResource($updated);
    }

    public function reject(int $id, UpdateTicketStatusRequest $request): BackofficeTicketResource
    {
        $ticket = Ticket::query()->findOrFail($id);
        $data = $request->validated();

        $updated = $this->workflowService->transitionStatus(
            $ticket,
            Ticket::STATUS_RECHAZADA,
            $request->user(),
            $data['note']
        );

        return new BackofficeTicketResource($updated);
    }
}