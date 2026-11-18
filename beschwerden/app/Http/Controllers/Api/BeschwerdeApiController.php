<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\NeueBeschwerde;
use App\Exceptions\UngueltigerStatuswechsel;
use App\Http\Controllers\Controller;
use App\Http\Requests\BeschwerdeRequest;
use App\Http\Requests\StatuswechselRequest;
use App\Http\Resources\BeschwerdeResource;
use App\Models\Beschwerde;
use App\Services\BeschwerdeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

// REST-API für andere Systeme (z. B. Bürgerportal, Angular-Frontend).
// Gleiche Fachlogik (BeschwerdeService) und gleiche Validierung (Form Requests) wie die Masken.
// → Handbuch 17.2 „API-Routen und Controller“
class BeschwerdeApiController extends Controller
{
    public function __construct(private readonly BeschwerdeService $service) {}

    // GET /api/v1/beschwerden?status=…&q=…&page=2
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Beschwerde::class);

        $beschwerden = Beschwerde::with(['kategorie', 'fachbereich'])
            ->gefiltert($request->only(['q', 'status', 'fachbereich_id', 'kategorie_id', 'ueberfaellig']))
            ->latest('eingegangen_am')
            ->paginate(min((int) $request->query('pro_seite', 25), 100))
            ->withQueryString();

        // collection() + Paginator: JSON enthält data, links und meta (Seiten, Gesamtzahl)
        return BeschwerdeResource::collection($beschwerden);
    }

    // GET /api/v1/beschwerden/{id}
    public function show(Beschwerde $beschwerde): BeschwerdeResource
    {
        Gate::authorize('view', $beschwerde);

        return new BeschwerdeResource($beschwerde->load(['kategorie', 'fachbereich', 'statuswechsel']));
    }

    // POST /api/v1/beschwerden  → 201 Created mit Location-Header
    public function store(BeschwerdeRequest $request): JsonResponse
    {
        $beschwerde = $this->service->erfassen(NeueBeschwerde::ausArray($request->validated()), $request->user());

        return (new BeschwerdeResource($beschwerde->load(['kategorie', 'fachbereich'])))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.beschwerden.show', $beschwerde));
    }

    // PATCH /api/v1/beschwerden/{id}/status
    public function status(StatuswechselRequest $request, Beschwerde $beschwerde): BeschwerdeResource|JsonResponse
    {
        try {
            $this->service->statusWechseln($beschwerde, $request->neuerStatus(), $request->user(), $request->input('bemerkung'));
        } catch (UngueltigerStatuswechsel $e) {
            // 422 im gleichen Format wie Validierungsfehler – einfach für Clients
            return response()->json(['message' => $e->getMessage(), 'errors' => ['status' => [$e->getMessage()]]], 422);
        }

        return new BeschwerdeResource($beschwerde->load(['kategorie', 'fachbereich', 'statuswechsel']));
    }
}
