<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\NetController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\HarvestLogController;
use App\Http\Controllers\StockingLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PondSupplyController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BreederStockingLogController;
use App\Http\Controllers\WaterParameterController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\WorkerTransferController;
use App\Http\Controllers\AdminTransferController;
use App\Http\Controllers\TransferLogController;

// Public routes
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // ----------------------------
    // User Management
    // ----------------------------
    Route::get('/activity-log/export', [ActivityLogController::class, 'export']);
    Route::get('/activity-log', [ActivityLogController::class, 'index']);
    Route::get('/users/pending', [UserController::class, 'pending']);
    Route::put('/users/{id}/approve', [UserController::class, 'approve']);
    Route::put('/users/{id}/reject', [UserController::class, 'reject']);
    Route::get('/users/workers/approved', [UserController::class, 'approvedWorkers']);

    // ----------------------------
    // Ponds & Nets
    // ----------------------------
    Route::get('/ponds/all', [PondController::class, 'allPonds']);
    Route::apiResource('ponds', PondController::class);
    Route::get('/ponds/{id}/status', [PondController::class, 'getPondStatus']);
    Route::get('/assigned-ponds', [PondController::class, 'index']);
    Route::apiResource('nets', NetController::class);

    // ----------------------------
    // Assignments
    // ----------------------------
    Route::apiResource('assignments', AssignmentController::class);
    Route::get('/assignments/worker/{user_id}', [AssignmentController::class, 'getByWorker']);

    // ----------------------------
    // Harvest Logs
    // ----------------------------
    Route::apiResource('harvest-logs', HarvestLogController::class)->except(['update']);
    Route::get('harvest-logs', [HarvestLogController::class,'index']);
    Route::post('harvest-logs', [HarvestLogController::class,'store']);
    Route::get('harvest-logs/{id}', [HarvestLogController::class,'show']);
    Route::delete('harvest-logs/{id}', [HarvestLogController::class,'destroy']);

    // ----------------------------
    // Stocking Logs
    // ----------------------------
    Route::get('stocking-logs', [StockingLogController::class,'index']);
    Route::post('stocking-logs', [StockingLogController::class,'store']);
    Route::delete('stocking-logs/{id}', [StockingLogController::class,'destroy']);
    Route::get('stocking-logs/{pond_id}/worker/{user_id}', [StockingLogController::class,'getByWorker']);

    // ----------------------------
    // Pond Supplies
    // ----------------------------
    Route::get('/pond-supplies', [PondSupplyController::class,'index']);
    Route::post('/pond-supplies', [PondSupplyController::class,'store']);
    Route::put('/pond-supplies/{supply}', [PondSupplyController::class,'updateStatus']);

    // ----------------------------
    // Reports
    // ----------------------------
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::put('/reports/{id}', [ReportController::class, 'update']);
    Route::delete('/reports/{id}', [ReportController::class, 'destroy']);

    // ----------------------------
    // Tasks
    // ----------------------------
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);
    Route::put('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
    Route::post('/tasks/assign', [TaskController::class, 'assignToPond']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::get('/tasks/ponds', [TaskController::class, 'tasksForPondWorker']);

    // ----------------------------
    // Breeder Stocking Logs
    // ----------------------------
    Route::get('/breederlogs', [BreederStockingLogController::class, 'index']);
    Route::post('/breederlogs', [BreederStockingLogController::class, 'store']);
    Route::put('/breederlogs/{id}', [BreederStockingLogController::class, 'update']);
    Route::delete('/breederlogs/{id}', [BreederStockingLogController::class, 'destroy']);

    // ----------------------------
    // Water Parameters
    // ----------------------------
    Route::get('/water-parameters', [WaterParameterController::class, 'index']);
    Route::get('/water-parameters/{id}', [WaterParameterController::class, 'show']);
    Route::post('/water-parameters', [WaterParameterController::class, 'store']);
    // ----------------------------
    Route::get('worker/transfers', [WorkerTransferController::class, 'index']);
    Route::post('worker/transfers', [WorkerTransferController::class, 'store']);
    Route::delete('worker/transfers/{id}', [WorkerTransferController::class, 'destroy']);

    // ----------------------------
    // Admin Transfer Routes
    // ----------------------------
    Route::get('admin/transfers', [TransferLogController::class, 'index']); // fetch all transfers
    Route::get('admin/transfers/pending', [TransferLogController::class, 'pending']); // fetch pending only
    Route::put('admin/transfers/{id}/approve', [TransferLogController::class, 'approve']);
    Route::put('admin/transfers/{id}/reject', [TransferLogController::class, 'reject']);

    // Admin approves or rejects harvest requests
Route::put('harvest-logs/{id}/approve', [HarvestLogController::class, 'approve']);
Route::put('harvest-logs/{id}/reject', [HarvestLogController::class, 'reject']);

    // ----------------------------
    // Test endpoint
    // ----------------------------
    Route::get('/test', function () {
        return response()->json(['message' => 'API working with auth!']);
    });

});
