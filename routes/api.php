    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\PondController;
    use App\Http\Controllers\NetController;
    use App\Http\Controllers\AssignmentController;
    use App\Http\Controllers\HarvestLogController;
    use App\Http\Controllers\TransferLogController;
    use App\Http\Controllers\StockingLogController;
    use App\Http\Controllers\ReportController;
    use App\Http\Controllers\PondSupplyController;
    use App\Http\Controllers\TaskController;
    use App\Http\Controllers\BreederStockingLogController;
    use App\Http\Controllers\WaterParameterController;
    use App\Http\Controllers\ActivityLogController;

    // ==========================
    // PUBLIC ROUTES (NO TOKEN)
    // ==========================
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);

    // ==========================
    // PROTECTED ROUTES (TOKEN REQUIRED)
    // ==========================
    Route::middleware('auth:sanctum')->group(function () {

        // --------------------------
        // User Approval (Admin)
        // --------------------------
        Route::get('/activity-log/export', [ActivityLogController::class, 'export']);
        Route::get('/activity-log', [ActivityLogController::class, 'index']);
        Route::get('/users/pending', [UserController::class, 'pending']);
        Route::put('/users/{id}/approve', [UserController::class, 'approve']);
        Route::put('/users/{id}/reject', [UserController::class, 'reject']);
        Route::get('/users/workers/approved', [UserController::class, 'approvedWorkers']);

        // --------------------------
        // Pond Management
        // --------------------------// routes/api.php
    Route::get('/tasks/ponds', [TaskController::class, 'tasksForPondWorker']);

        // Admin: list all ponds
    Route::get('/ponds/all', [PondController::class, 'allPonds']);

        Route::apiResource('ponds', PondController::class);             // Admin full CRUD
        Route::get('/ponds/{id}/status', [PondController::class, 'getPondStatus']);

        // Worker-only: fetch only assigned ponds
        Route::get('/assigned-ponds', [PondController::class, 'index']); // use ?worker_id=XX

        // --------------------------
        // Net Management
        // --------------------------
        Route::apiResource('nets', NetController::class);

        // --------------------------
        // Assignments
        // --------------------------
        Route::apiResource('assignments', AssignmentController::class);
        Route::get('/assignments/worker/{user_id}', [AssignmentController::class, 'getByWorker']);

        // --------------------------
        // Harvest Logs
        // --------------------------
        Route::apiResource('harvest-logs', HarvestLogController::class)->except(['update']);
        Route::get('harvest-logs', [HarvestLogController::class,'index']);
        Route::post('harvest-logs', [HarvestLogController::class,'store']);
        Route::get('harvest-logs/{id}', [HarvestLogController::class,'show']);
        Route::delete('harvest-logs/{id}', [HarvestLogController::class,'destroy']);

        // --------------------------
        // Transfer Logs
        // --------------------------
        Route::apiResource('transfer-logs', TransferLogController::class);

        // --------------------------
        // Stocking Logs
        // --------------------------
        Route::get('stocking-logs', [StockingLogController::class,'index']);
        Route::post('stocking-logs', [StockingLogController::class,'store']);
        Route::delete('stocking-logs/{id}', [StockingLogController::class,'destroy']);
        Route::get('stocking-logs/{pond_id}/worker/{user_id}', [StockingLogController::class,'getByWorker']);

        // --------------------------
        // Pond Supplies
        // --------------------------
        Route::get('/pond-supplies', [PondSupplyController::class,'index']);
        Route::post('/pond-supplies', [PondSupplyController::class,'store']);
        Route::put('/pond-supplies/{supply}', [PondSupplyController::class,'updateStatus']);

        // --------------------------
        // Reports
        // --------------------------
        Route::get('/reports', [ReportController::class, 'index']);
        Route::post('/reports', [ReportController::class, 'store']);
        Route::put('/reports/{id}', [ReportController::class, 'update']);
        Route::delete('/reports/{id}', [ReportController::class, 'destroy']);

        // --------------------------
        // Tasks
        // --------------------------
        Route::get('/tasks', [TaskController::class, 'index']);             // Worker: list tasks in pond
        Route::get('/tasks/{id}', [TaskController::class, 'show']);         // Task details
        Route::put('/tasks/{id}/status', [TaskController::class, 'updateStatus']); // Update status
        Route::post('/tasks/assign', [TaskController::class, 'assignToPond']);      // Assign task to pond
        Route::post('/tasks', [TaskController::class, 'store']);            // Admin: create reusable task template

        // --------------------------
        // Breeder Logs
        // --------------------------
        Route::get('/breederlogs', [BreederStockingLogController::class, 'index']);
        Route::post('/breederlogs', [BreederStockingLogController::class, 'store']);
        Route::put('/breederlogs/{id}', [BreederStockingLogController::class, 'update']);
        Route::delete('/breederlogs/{id}', [BreederStockingLogController::class, 'destroy']);

        // --------------------------
        // Water Parameters
        // --------------------------
        Route::get('/water-parameters', [WaterParameterController::class, 'index']);
        Route::get('/water-parameters/{id}', [WaterParameterController::class, 'show']);
        Route::post('/water-parameters', [WaterParameterController::class, 'store']);

        // --------------------------
        // Test route
        // --------------------------
        Route::get('/test', function () {
            return response()->json(['message' => 'API working with auth!']);
        });

    });
